<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Helper;
use PDOException;

class Pesanan {
    private static ?array $waNotifCache = null;
    private static ?array $siapAmbilSummaryCache = null;

    public static function all(?string $status = null, ?string $keyword = null, ?int $limit = null): array {
        $sql = "SELECT ps.*, p.nama_pelanggan, p.no_telepon, a.nama_anggota,
                (SELECT COUNT(*) FROM detail_pesanan d WHERE d.id_pesanan = ps.id_pesanan) AS total_item,
                (SELECT STRING_AGG(l.nama_layanan, ', ')
                 FROM detail_pesanan dp 
                 JOIN layanan l ON dp.id_layanan = l.id_layanan 
                 WHERE dp.id_pesanan = ps.id_pesanan) AS daftar_layanan,
                COALESCE((SELECT SUM(dp.jumlah) FROM detail_pesanan dp WHERE dp.id_pesanan = ps.id_pesanan), 1) AS total_berat,
                COALESCE((SELECT l.satuan FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan LIMIT 1), 'kg') AS satuan,
                (SELECT STRING_AGG(CONCAT(RTRIM(RTRIM(TO_CHAR(u.total_qty, 'FM999999990.00'), '0'), '.'), ' ', CASE WHEN LOWER(u.satuan) = 'm2' THEN 'm²' ELSE u.satuan END), ', ')
                 FROM (SELECT l.satuan, SUM(dp.jumlah) AS total_qty FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan GROUP BY l.satuan ORDER BY l.satuan ASC) u) AS ringkasan_muatan,
                COALESCE((SELECT JSON_AGG(JSON_BUILD_OBJECT('id_detail', dp.id_detail, 'nama_layanan', l.nama_layanan, 'jumlah', dp.jumlah, 'satuan', l.satuan, 'harga_satuan', dp.harga_satuan, 'ikon', l.ikon, 'status_item', COALESCE(dp.status_item, ps.status_cucian)) ORDER BY dp.id_detail ASC)
                 FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan), '[]') AS items_json,
                (SELECT mp.nama_metode FROM pembayaran pay JOIN metode_pembayaran mp ON pay.id_metode = mp.id_metode WHERE pay.id_pesanan = ps.id_pesanan ORDER BY pay.tanggal_pembayaran DESC LIMIT 1) AS metode_pembayaran
                FROM pesanan ps
                JOIN pelanggan p ON ps.id_pelanggan = p.id_pelanggan
                LEFT JOIN anggota a ON ps.id_anggota = a.id_anggota
                WHERE 1=1";
        
        $params = [];

        if ($status && $status !== 'Semua') {
            $sql .= " AND ps.status_cucian = :status";
            $params['status'] = $status;
        }

        if ($keyword) {
            $sql .= " AND (ps.id_pesanan ILIKE :kw OR p.nama_pelanggan ILIKE :kw OR p.no_telepon ILIKE :kw)";
            $params['kw'] = '%' . $keyword . '%';
        }

        $sql .= " ORDER BY ps.tanggal_masuk DESC";

        if ($limit !== null && $limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }

        return Database::query($sql, $params);
    }

    public static function findById(string $id): ?array {
        $sql = "SELECT ps.*, p.nama_pelanggan, p.no_telepon, a.nama_anggota
                FROM pesanan ps
                JOIN pelanggan p ON ps.id_pelanggan = p.id_pelanggan
                LEFT JOIN anggota a ON ps.id_anggota = a.id_anggota
                WHERE ps.id_pesanan = :id";
        return Database::fetch($sql, ['id' => $id]);
    }

    public static function findWithDetails(string $id): ?array {
        $order = self::findById($id);
        if (!$order) {
            return null;
        }

        // Ambil detail item layanan
        $sqlItems = "SELECT dp.*, l.nama_layanan, l.satuan, l.estimasi_waktu
                     FROM detail_pesanan dp
                     JOIN layanan l ON dp.id_layanan = l.id_layanan
                     WHERE dp.id_pesanan = :id";
        $order['items'] = Database::query($sqlItems, ['id' => $id]);

        // Ambil riwayat pembayaran
        $sqlPayments = "SELECT pb.*, mp.nama_metode, a.nama_anggota
                        FROM pembayaran pb
                        JOIN metode_pembayaran mp ON pb.id_metode = mp.id_metode
                        LEFT JOIN anggota a ON pb.id_anggota = a.id_anggota
                        WHERE pb.id_pesanan = :id
                        ORDER BY pb.tanggal_pembayaran ASC";
        $order['pembayaran'] = Database::query($sqlPayments, ['id' => $id]);

        // Ambil riwayat status timeline
        $sqlTimeline = "SELECT rs.*, a.nama_anggota
                        FROM riwayat_status rs
                        LEFT JOIN anggota a ON rs.id_anggota = a.id_anggota
                        WHERE rs.id_pesanan = :id
                        ORDER BY rs.waktu_status ASC";
        $order['timeline'] = Database::query($sqlTimeline, ['id' => $id]);

        return $order;
    }

    /**
     * Membuat pesanan baru dengan transaksi database atomic
     */
    public static function create(array $orderData, array $itemsData, ?array $paymentData = null): ?string {
        $pdo = Database::getConnection();

        try {
            $pdo->beginTransaction();

            $idPesanan = Helper::generateInvoice();

            // Hitung tanggal keluar (deadline) berdasarkan max estimasi waktu layanan
            $maxJam = 24;
            foreach ($itemsData as $it) {
                if (isset($it['estimasi_waktu']) && (int)$it['estimasi_waktu'] > 0) {
                    $maxJam = max($maxJam, (int)$it['estimasi_waktu']);
                }
            }
            if (!empty($orderData['is_kilat']) || $orderData['is_kilat'] == 1) {
                $maxJam = min($maxJam, 6); // Kilat max 6 jam
            }
            $tanggalKeluar = date('Y-m-d H:i:s', strtotime("+{$maxJam} hours"));

            // 1. Insert Pesanan
            $sqlOrder = "INSERT INTO pesanan (
                            id_pesanan, tanggal_masuk, tanggal_keluar, status_cucian, 
                            total_harga, status_pembayaran, lokasi_rak, catatan_khusus, 
                            is_kilat, id_pelanggan, id_anggota
                         ) VALUES (
                            :id, CURRENT_TIMESTAMP, :tgl_keluar, :status_cucian,
                            :total, :status_bayar, :rak, :catatan,
                            :kilat, :pelanggan, :anggota
                         )";
            
            $stmt = $pdo->prepare($sqlOrder);
            $stmt->execute([
                'id'            => $idPesanan,
                'tgl_keluar'    => $tanggalKeluar,
                'status_cucian' => $orderData['status_cucian'] ?? 'Antrean',
                'total'         => $orderData['total_harga'],
                'status_bayar'  => $orderData['status_pembayaran'] ?? 'Belum Lunas',
                'rak'           => $orderData['lokasi_rak'] ?? null,
                'catatan'       => $orderData['catatan_khusus'] ?? '',
                'kilat'         => !empty($orderData['is_kilat']) ? 'true' : 'false',
                'pelanggan'     => $orderData['id_pelanggan'],
                'anggota'       => $orderData['id_anggota'] ?? null
            ]);

            // 2. Insert Detail Pesanan
            $sqlDetail = "INSERT INTO detail_pesanan (id_detail, jumlah, harga_satuan, id_pesanan, id_layanan, status_item)
                          VALUES (:id_det, :jml, :hrg, :id_pes, :id_lay, 'Antrean')";
            $stmtDet = $pdo->prepare($sqlDetail);

            foreach ($itemsData as $item) {
                $idDet = Helper::generateId('DET-', 'detail_pesanan', 'id_detail', 3);
                $stmtDet->execute([
                    'id_det' => $idDet,
                    'jml'    => $item['jumlah'],
                    'hrg'    => $item['harga_satuan'],
                    'id_pes' => $idPesanan,
                    'id_lay' => $item['id_layanan']
                ]);
            }

            // 3. Insert Pembayaran (jika langsung bayar)
            if ($paymentData && !empty($paymentData['jumlah_bayar']) && (float)$paymentData['jumlah_bayar'] > 0) {
                $idPay = Helper::generateId('PAY-', 'pembayaran', 'id_pembayaran', 3);
                $sqlPay = "INSERT INTO pembayaran (id_pembayaran, tanggal_pembayaran, jumlah_bayar, uang_kembalian, id_pesanan, id_metode, id_anggota)
                           VALUES (:id, CURRENT_TIMESTAMP, :bayar, :kembali, :pesanan, :metode, :anggota)";
                $stmtPay = $pdo->prepare($sqlPay);
                $stmtPay->execute([
                    'id'      => $idPay,
                    'bayar'   => $paymentData['jumlah_bayar'],
                    'kembali' => $paymentData['uang_kembalian'] ?? 0,
                    'pesanan' => $idPesanan,
                    'metode'  => $paymentData['id_metode'] ?? 'MET-01',
                    'anggota' => $orderData['id_anggota'] ?? null
                ]);
            }

            // 4. Insert Riwayat Status Awal
            $idRw = Helper::generateId('RW-', 'riwayat_status', 'id_riwayat', 3);
            $sqlRw = "INSERT INTO riwayat_status (id_riwayat, status, waktu_status, keterangan, id_pesanan, id_anggota)
                      VALUES (:id, 'Antrean', CURRENT_TIMESTAMP, 'Pesanan baru diterima di kasir', :pesanan, :anggota)";
            $stmtRw = $pdo->prepare($sqlRw);
            $stmtRw->execute([
                'id'      => $idRw,
                'pesanan' => $idPesanan,
                'anggota' => $orderData['id_anggota'] ?? null
            ]);

            $pdo->commit();
            return $idPesanan;

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Order create error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update status pengerjaan cucian (Antrean -> Dicuci -> Disetrika -> Siap Diambil -> Selesai)
     */
    public static function updateStatus(string $id, string $newStatus, ?string $userId = null, ?string $note = null, ?string $rak = null): bool {
        $pdo = Database::getConnection();

        try {
            $pdo->beginTransaction();

            $isProcessingStatus = in_array($newStatus, ['Antrean', 'Dicuci', 'Disetrika'], true);
            $clearRak = ($rak === '' || $rak === 'clear' || $rak === false);
            $explicitRak = (!$clearRak && $rak !== null) ? $rak : null;

            // Ambil item agar rak per item (format status|rak) tidak hilang saat status diubah global.
            $stmtItems = $pdo->prepare("SELECT id_detail, COALESCE(status_item, '') AS status_item FROM detail_pesanan WHERE id_pesanan = :id ORDER BY id_detail ASC");
            $stmtItems->execute(['id' => $id]);
            $existingItems = $stmtItems->fetchAll(\PDO::FETCH_ASSOC);

            $stmtUpdateItem = $pdo->prepare("UPDATE detail_pesanan SET status_item = :status WHERE id_detail = :id_detail AND id_pesanan = :id_pesanan");
            $rakList = [];
            foreach ($existingItems as $itRow) {
                $parts = explode('|', (string)$itRow['status_item'], 2);
                $existingRak = trim($parts[1] ?? '');
                if ($existingRak === 'N/A') {
                    $existingRak = '';
                }

                if ($isProcessingStatus || $clearRak) {
                    $itemRak = 'N/A';
                } elseif ($explicitRak !== null) {
                    $itemRak = $explicitRak;
                } else {
                    // Pertahankan rak per item yang sudah tersimpan
                    $itemRak = $existingRak !== '' ? $existingRak : 'N/A';
                }

                if ($itemRak !== 'N/A' && !in_array($itemRak, $rakList, true)) {
                    $rakList[] = $itemRak;
                }

                $stmtUpdateItem->execute([
                    'status'     => $newStatus . '|' . $itemRak,
                    'id_detail'  => $itRow['id_detail'],
                    'id_pesanan' => $id
                ]);
            }

            $updateRakSql = "";
            $params = [
                'id'     => $id,
                'status' => $newStatus
            ];

            if ($isProcessingStatus || $clearRak) {
                $updateRakSql = ", lokasi_rak = NULL";
            } elseif ($explicitRak !== null) {
                $updateRakSql = ", lokasi_rak = :rak";
                $params['rak'] = $explicitRak;
            } elseif (!empty($rakList)) {
                $updateRakSql = ", lokasi_rak = :rak";
                $params['rak'] = implode(', ', $rakList);
            }

            $updateKeluarSql = "";
            if ($newStatus === 'Selesai') {
                $updateKeluarSql = ", tanggal_keluar = CURRENT_TIMESTAMP";
            }

            $sql = "UPDATE pesanan SET status_cucian = :status {$updateRakSql} {$updateKeluarSql} WHERE id_pesanan = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            // Tambahkan ke riwayat_status
            $idRw = Helper::generateId('RW-', 'riwayat_status', 'id_riwayat', 3);
            $defaultNote = "Status diperbarui menjadi {$newStatus}";
            if ($rak) {
                $defaultNote .= " (Rak: {$rak})";
            }
            $keterangan = !empty($note) ? $note : $defaultNote;

            $sqlRw = "INSERT INTO riwayat_status (id_riwayat, status, waktu_status, keterangan, id_pesanan, id_anggota)
                      VALUES (:id, :status, CURRENT_TIMESTAMP, :ket, :pesanan, :anggota)";
            $stmtRw = $pdo->prepare($sqlRw);
            $stmtRw->execute([
                'id'      => $idRw,
                'status'  => $newStatus,
                'ket'     => $keterangan,
                'pesanan' => $id,
                'anggota' => $userId
            ]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    /**
     * Update status pengerjaan per item layanan (detail_pesanan.status_item)
     * dan otomatis menghitung ulang status agregat pada tabel pesanan.
     */
    public static function updateItemStatus(string $idPesanan, string $idDetail, string $newStatus, ?string $userId = null, ?string $note = null, ?string $rak = null): bool {
        $pdo = Database::getConnection();

        try {
            $pdo->beginTransaction();

            // 1. Update status item layanan spesifik
            // Simpan status|rak
            $rakValue = ($rak && $rak !== 'clear') ? $rak : 'N/A';
            $statusItem = $newStatus . '|' . $rakValue;
            
            $stmtItem = $pdo->prepare("UPDATE detail_pesanan SET status_item = :status WHERE id_detail = :id_detail AND id_pesanan = :id_pesanan");
            $stmtItem->execute([
                'status'     => $statusItem,
                'id_detail'  => $idDetail,
                'id_pesanan' => $idPesanan
            ]);

            // 2. Ambil nama layanan untuk catatan riwayat
            $stmtSrv = $pdo->prepare("SELECT l.nama_layanan FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_detail = :id_detail");
            $stmtSrv->execute(['id_detail' => $idDetail]);
            $srvName = $stmtSrv->fetchColumn() ?: 'Layanan';

            // 3. Hitung ulang status agregat pesanan berdasarkan semua item layanan
            $stmtAll = $pdo->prepare("SELECT COALESCE(status_item, 'Antrean') AS st FROM detail_pesanan WHERE id_pesanan = :id_pesanan ORDER BY id_detail ASC");
            $stmtAll->execute(['id_pesanan' => $idPesanan]);
            $allStatusesRaw = $stmtAll->fetchAll(\PDO::FETCH_COLUMN);
            
            $statuses = [];
            $rakList = [];
            foreach ($allStatusesRaw as $s) {
                $parts = array_map('trim', explode('|', (string)$s, 2));
                $statuses[] = $parts[0];
                if (isset($parts[1]) && $parts[1] !== '' && $parts[1] !== 'N/A' && !in_array($parts[1], $rakList, true)) {
                    $rakList[] = $parts[1];
                }
            }

            $allDone = !empty($statuses);
            $hasDone = false;
            $hasDisetrika = false;
            $hasDicuci = false;
            foreach ($statuses as $st) {
                if (in_array($st, ['Siap Diambil', 'Selesai', 'Sudah Diambil'], true)) {
                    $hasDone = true;
                } else {
                    $allDone = false;
                }
                if ($st === 'Disetrika') $hasDisetrika = true;
                if ($st === 'Dicuci') $hasDicuci = true;
            }

            if ($allDone) {
                $aggStatus = 'Siap Diambil';
            } elseif ($hasDisetrika) {
                $aggStatus = 'Disetrika';
            } elseif ($hasDicuci || $hasDone) {
                $aggStatus = 'Dicuci';
            } else {
                $aggStatus = 'Antrean';
            }

            $updateRakSql = "";
            $orderParams = [
                'status' => $aggStatus,
                'id'     => $idPesanan
            ];
            
            // Gabungkan semua rak unik dari tiap item untuk disimpan di kolom pesanan.lokasi_rak
            if (!empty($rakList)) {
                $updateRakSql = ", lokasi_rak = :rak";
                $orderParams['rak'] = implode(', ', $rakList);
            } elseif ($rak === 'clear' || (!$hasDone && $rak === '')) {
                $updateRakSql = ", lokasi_rak = NULL";
            }

            $stmtOrder = $pdo->prepare("UPDATE pesanan SET status_cucian = :status {$updateRakSql} WHERE id_pesanan = :id");
            $stmtOrder->execute($orderParams);

            // 4. Catat riwayat status
            $idRw = Helper::generateId('RW-', 'riwayat_status', 'id_riwayat', 3);
            $defaultNote = "{$srvName} diperbarui menjadi {$newStatus}";
            if ($rak && $rak !== 'clear') {
                $defaultNote .= " (Rak: {$rak})";
            }
            $keterangan = !empty($note) ? "{$srvName}: {$note}" : $defaultNote;

            $stmtRw = $pdo->prepare("INSERT INTO riwayat_status (id_riwayat, status, waktu_status, keterangan, id_pesanan, id_anggota)
                                     VALUES (:id, :status, CURRENT_TIMESTAMP, :ket, :pesanan, :anggota)");
            $stmtRw->execute([
                'id'      => $idRw,
                'status'  => $newStatus,
                'ket'     => $keterangan,
                'pesanan' => $idPesanan,
                'anggota' => $userId
            ]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    /**
     * Pelunasan pembayaran saat pesanan diambil
     */
    public static function bayarPelunasan(string $idPesanan, float $jumlahBayar, float $kembalian, string $metode, ?string $userId = null): bool {
        $pdo = Database::getConnection();

        try {
            $pdo->beginTransaction();

            // Row-level lock untuk mencegah race condition / double payment akibat double click
            $stmtLock = $pdo->prepare("SELECT status_pembayaran FROM pesanan WHERE id_pesanan = :id FOR UPDATE");
            $stmtLock->execute(['id' => $idPesanan]);
            $currentOrder = $stmtLock->fetch();

            if ($currentOrder && strtolower($currentOrder['status_pembayaran']) === 'lunas') {
                $pdo->commit();
                return true; // Sudah lunas oleh proses concurrent lain
            }

            // Normalisasi metode pembayaran ke ID foreign key valid
            $methodMap = [
                'tunai'    => 'MET-01',
                'cash'     => 'MET-01',
                'transfer' => 'MET-02',
                'bank'     => 'MET-02',
                'qris'     => 'MET-03',
                'ewallet'  => 'MET-03',
                'nanti'    => 'MET-04'
            ];
            $cleanMetode = $methodMap[strtolower($metode)] ?? $metode;

            // Insert pembayaran
            $idPay = Helper::generateId('PAY-', 'pembayaran', 'id_pembayaran', 3);
            $sqlPay = "INSERT INTO pembayaran (id_pembayaran, tanggal_pembayaran, jumlah_bayar, uang_kembalian, id_pesanan, id_metode, id_anggota)
                       VALUES (:id, CURRENT_TIMESTAMP, :bayar, :kembali, :pesanan, :metode, :anggota)";
            $stmtPay = $pdo->prepare($sqlPay);
            $stmtPay->execute([
                'id'      => $idPay,
                'bayar'   => $jumlahBayar,
                'kembali' => $kembalian,
                'pesanan' => $idPesanan,
                'metode'  => $cleanMetode,
                'anggota' => $userId
            ]);

            // Update status pembayaran pesanan
            $sqlOrder = "UPDATE pesanan SET status_pembayaran = 'Lunas' WHERE id_pesanan = :id";
            $stmtOrder = $pdo->prepare($sqlOrder);
            $stmtOrder->execute(['id' => $idPesanan]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    /**
     * Mengambil daftar pesanan di lantai produksi (Antrean, Dicuci, Disetrika)
     * Terintegrasi 100% database dengan prioritas Kilat, deadline tercepat, dan waktu masuk.
     */
    public static function getAntreanProduksi(): array {
        $sql = "SELECT ps.*, p.nama_pelanggan, p.no_telepon,
                (SELECT STRING_AGG(l.nama_layanan, ', ')
                 FROM detail_pesanan dp
                 JOIN layanan l ON dp.id_layanan = l.id_layanan
                 WHERE dp.id_pesanan = ps.id_pesanan) AS daftar_layanan,
                (SELECT l.nama_layanan FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan LIMIT 1) AS nama_layanan,
                COALESCE((SELECT SUM(dp.jumlah) FROM detail_pesanan dp WHERE dp.id_pesanan = ps.id_pesanan), 1) AS total_berat,
                COALESCE((SELECT l.satuan FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan LIMIT 1), 'kg') AS satuan,
                (SELECT STRING_AGG(CONCAT(l.nama_layanan, ' (', dp.jumlah, ' ', l.satuan, ')'), ', ')
                 FROM detail_pesanan dp 
                 JOIN layanan l ON dp.id_layanan = l.id_layanan 
                 WHERE dp.id_pesanan = ps.id_pesanan) AS rincian_item,
                COALESCE((SELECT JSON_AGG(JSON_BUILD_OBJECT('id_detail', dp.id_detail, 'nama_layanan', l.nama_layanan, 'jumlah', dp.jumlah, 'satuan', l.satuan, 'harga_satuan', dp.harga_satuan, 'ikon', l.ikon, 'alur_pengerjaan', l.alur_pengerjaan, 'nama_kategori', kl.nama_kategori, 'status_item', COALESCE(dp.status_item, ps.status_cucian)) ORDER BY dp.id_detail ASC)
                 FROM detail_pesanan dp
                 JOIN layanan l ON dp.id_layanan = l.id_layanan
                 LEFT JOIN kategori_layanan kl ON l.id_kategori = kl.id_kategori
                 WHERE dp.id_pesanan = ps.id_pesanan), '[]') AS items_json
                FROM pesanan ps
                JOIN pelanggan p ON ps.id_pelanggan = p.id_pelanggan
                WHERE ps.status_cucian IN ('Antrean', 'Dicuci', 'Disetrika', 'Siap Diambil')
                ORDER BY CASE WHEN ps.is_kilat IS TRUE THEN 1 ELSE 0 END DESC, ps.tanggal_keluar ASC, ps.tanggal_masuk ASC";
        return Database::query($sql);
    }

    /**
     * Mengambil daftar pesanan yang siap diambil di rak
     * Terintegrasi 100% database tanpa data dummy
     * @param string|null $rak Filter lokasi rak
     * @param string $tab 'aktif' (hanya Siap Diambil), 'riwayat' (Sudah diserahkan hari ini), atau 'semua'
     */
    public static function getSiapAmbil(?string $rak = null, string $tab = 'aktif'): array {
        if ($tab === 'riwayat') {
            $statusCondition = "ps.status_cucian IN ('Selesai', 'Sudah Diambil') AND (DATE(ps.tanggal_keluar) = CURRENT_DATE OR EXISTS (SELECT 1 FROM riwayat_status rw WHERE rw.id_pesanan = ps.id_pesanan AND rw.status IN ('Selesai', 'Sudah Diambil') AND DATE(rw.waktu_status) = CURRENT_DATE))";
        } elseif ($tab === 'semua') {
            $statusCondition = "ps.status_cucian IN ('Siap Diambil', 'Selesai', 'Sudah Diambil')";
        } else {
            // Default: 'aktif' - hanya yang masih ada di rak & belum diambil pelanggan
            $statusCondition = "ps.status_cucian = 'Siap Diambil'";
        }

        $sql = "SELECT ps.*, p.nama_pelanggan, p.no_telepon,
                (SELECT mp.nama_metode FROM pembayaran pay JOIN metode_pembayaran mp ON pay.id_metode = mp.id_metode WHERE pay.id_pesanan = ps.id_pesanan ORDER BY pay.tanggal_pembayaran DESC LIMIT 1) AS metode_bayar,
                (SELECT STRING_AGG(l.nama_layanan, ', ') FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan) AS daftar_layanan,
                (SELECT l.nama_layanan FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan LIMIT 1) AS nama_layanan,
                COALESCE((SELECT SUM(dp.jumlah) FROM detail_pesanan dp WHERE dp.id_pesanan = ps.id_pesanan), 1) AS total_berat,
                COALESCE((SELECT l.satuan FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan LIMIT 1), 'kg') AS satuan,
                (SELECT STRING_AGG(CONCAT(RTRIM(RTRIM(TO_CHAR(u.total_qty, 'FM999999990.00'), '0'), '.'), ' ', CASE WHEN LOWER(u.satuan) = 'm2' THEN 'm²' ELSE u.satuan END), ', ')
                 FROM (SELECT l.satuan, SUM(dp.jumlah) AS total_qty FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan GROUP BY l.satuan ORDER BY l.satuan ASC) u) AS ringkasan_muatan,
                COALESCE((SELECT JSON_AGG(JSON_BUILD_OBJECT('id_detail', dp.id_detail, 'nama_layanan', l.nama_layanan, 'jumlah', dp.jumlah, 'satuan', l.satuan, 'harga_satuan', dp.harga_satuan, 'ikon', l.ikon, 'status_item', COALESCE(dp.status_item, ps.status_cucian)) ORDER BY dp.id_detail ASC)
                 FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan), '[]') AS items_json
                FROM pesanan ps
                JOIN pelanggan p ON ps.id_pelanggan = p.id_pelanggan
                WHERE $statusCondition";
        
        $params = [];
        if ($rak && $rak !== 'Semua') {
            $sql .= " AND ps.lokasi_rak = :rak";
            $params['rak'] = $rak;
        }

        $sql .= " ORDER BY ps.tanggal_keluar DESC, ps.tanggal_masuk DESC, ps.id_pesanan DESC";

        $rows = Database::query($sql, $params);
        if ($tab === 'aktif' && ($rak === null || $rak === 'Semua')) {
            self::$siapAmbilSummaryCache = [
                'total' => count($rows),
                'items' => array_slice($rows, 0, 3),
            ];
        }
        return $rows;
    }

    /**
     * Ringkasan ringan untuk sidebar kasir: total Siap Diambil + maksimal 3 item teratas.
     * Satu query (window count) menggantikan countSiapAmbil() + getSiapAmbil().
     */
    public static function getSiapAmbilSummary(int $limit = 3): array {
        if (self::$siapAmbilSummaryCache === null) {
            try {
                $sql = "SELECT ps.id_pesanan, ps.lokasi_rak, p.nama_pelanggan, COUNT(*) OVER() AS total_count
                        FROM pesanan ps
                        JOIN pelanggan p ON ps.id_pelanggan = p.id_pelanggan
                        WHERE ps.status_cucian = 'Siap Diambil'
                        ORDER BY ps.tanggal_keluar DESC, ps.tanggal_masuk DESC, ps.id_pesanan DESC
                        LIMIT " . max(1, $limit);
                $rows = Database::query($sql);
                $total = $rows ? (int)$rows[0]['total_count'] : 0;
                foreach ($rows as &$row) {
                    unset($row['total_count']);
                }
                unset($row);
                self::$siapAmbilSummaryCache = ['total' => $total, 'items' => $rows];
            } catch (\Throwable $e) {
                self::$siapAmbilSummaryCache = ['total' => 0, 'items' => []];
            }
        }
        return self::$siapAmbilSummaryCache;
    }

    /**
     * Mencatat timestamp notifikasi WhatsApp untuk pesanan Siap Diambil
     * agar tombol Kabari WA otomatis hilang selama 24 jam dan muncul lagi jika belum diambil.
     */
    public static function markWaNotified(string $id): ?string {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("UPDATE pesanan SET wa_notified_at = CURRENT_TIMESTAMP WHERE id_pesanan = :id AND status_cucian = 'Siap Diambil' RETURNING wa_notified_at");
            $stmt->execute(['id' => $id]);
            $ts = $stmt->fetchColumn();
            return $ts ? (string)$ts : null;
        } catch (\Throwable $e) {
            error_log('markWaNotified error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Menghitung total cucian yang saat ini aktif di rak menunggu diambil
     */
    public static function countSiapAmbil(): int {
        return self::getSiapAmbilSummary(3)['total'];
    }

    /**
     * Data notifikasi gerai Siap Diambil yang belum dikabari WA dalam 24 jam.
     * Satu query (COUNT(*) OVER + LIMIT) dipakai bersama oleh daftar popover dan badge angka.
     */
    private static function loadWaNotifications(): array {
        if (self::$waNotifCache === null) {
            try {
                $sql = "SELECT ps.id_pesanan, ps.status_cucian, ps.status_pembayaran, ps.is_kilat,
                               ps.lokasi_rak, ps.tanggal_masuk, ps.tanggal_keluar, ps.total_harga,
                               ps.wa_notified_at,
                               p.nama_pelanggan, p.no_telepon,
                               (SELECT l.nama_layanan FROM detail_pesanan dp JOIN layanan l ON dp.id_layanan = l.id_layanan WHERE dp.id_pesanan = ps.id_pesanan LIMIT 1) AS nama_layanan,
                               COUNT(*) OVER() AS total_count
                        FROM pesanan ps
                        JOIN pelanggan p ON ps.id_pelanggan = p.id_pelanggan
                        WHERE ps.status_cucian = 'Siap Diambil'
                          AND (ps.wa_notified_at IS NULL OR ps.wa_notified_at <= CURRENT_TIMESTAMP - INTERVAL '24 hours')
                        ORDER BY ps.is_kilat DESC NULLS LAST, ps.tanggal_masuk DESC
                        LIMIT 8";
                $rows = Database::query($sql);
                $total = $rows ? (int)$rows[0]['total_count'] : 0;
                foreach ($rows as &$row) {
                    unset($row['total_count']);
                }
                unset($row);
                self::$waNotifCache = ['items' => $rows, 'count' => $total];
            } catch (\Throwable $e) {
                self::$waNotifCache = ['items' => [], 'count' => 0];
            }
        }
        return self::$waNotifCache;
    }

    public static function getStoreNotifications(int $limit = 8): array {
        $data = self::loadWaNotifications();
        return array_slice($data['items'], 0, $limit);
    }

    /**
     * Jumlah nota Siap Diambil yang belum dikabari WA (atau sudah lewat 24 jam).
     * Dipakai bersama oleh Dashboard dan badge Topbar agar angkanya selalu sinkron.
     */
    public static function countUnnotifiedWa(): int {
        return self::loadWaNotifications()['count'];
    }

    /**
     * Semua metrik dashboard dalam SATU query (subquery scalar) untuk menekan round-trip ke DB remote.
     */
    public static function getDashboardOverview(string $startDate, string $endDate, string $prevStart, string $prevEnd): array {
        $sql = "WITH p AS (
                    SELECT CAST(:s AS date) AS s, CAST(:e AS date) AS e,
                           CAST(:ps AS date) AS ps, CAST(:pe AS date) AS pe
                )
                SELECT
                    (SELECT COALESCE(SUM(jumlah_bayar - uang_kembalian), 0) FROM pembayaran WHERE DATE(tanggal_pembayaran) = CURRENT_DATE) AS omzet_today,
                    (SELECT COALESCE(SUM(jumlah_bayar - uang_kembalian), 0) FROM pembayaran WHERE DATE(tanggal_pembayaran) = CURRENT_DATE - INTERVAL '1 day') AS omzet_yesterday,
                    (SELECT COUNT(*) FROM pesanan WHERE status_cucian IN ('Antrean', 'Dicuci', 'Disetrika')) AS total_aktif,
                    (SELECT COUNT(*) FROM pesanan WHERE status_cucian = 'Siap Diambil') AS total_siap,
                    (SELECT COUNT(*) FROM pesanan WHERE DATE(tanggal_keluar) = CURRENT_DATE AND status_cucian IN ('Siap Diambil', 'Sudah Diambil', 'Selesai')) AS completed_today,
                    (SELECT COALESCE(SUM(total_harga), 0) FROM pesanan WHERE status_pembayaran = 'Belum Lunas' AND status_cucian != 'Dibatalkan') AS total_piutang,
                    (SELECT COUNT(*) FROM pesanan WHERE status_pembayaran = 'Belum Lunas' AND status_cucian != 'Dibatalkan') AS unpaid_count,
                    (SELECT COUNT(*) FROM pesanan) AS total_orders,
                    (SELECT COALESCE(SUM(pb.jumlah_bayar - pb.uang_kembalian), 0) FROM pembayaran pb, p WHERE DATE(pb.tanggal_pembayaran) BETWEEN p.s AND p.e) AS omzet_period,
                    (SELECT COUNT(pb.id_pembayaran) FROM pembayaran pb, p WHERE DATE(pb.tanggal_pembayaran) BETWEEN p.s AND p.e) AS paid_trx_period,
                    (SELECT COALESCE(SUM(pb.jumlah_bayar - pb.uang_kembalian), 0) FROM pembayaran pb, p WHERE DATE(pb.tanggal_pembayaran) BETWEEN p.ps AND p.pe) AS omzet_prev,
                    (SELECT COALESCE(SUM(pg.jumlah), 0) FROM pengeluaran pg, p WHERE DATE(pg.tanggal_pengeluaran) BETWEEN p.s AND p.e) AS exp_period,
                    (SELECT COUNT(*) FROM pesanan WHERE status_cucian = 'Antrean') AS stage_antrean,
                    (SELECT COUNT(*) FROM pesanan WHERE status_cucian = 'Dicuci') AS stage_dicuci,
                    (SELECT COUNT(*) FROM pesanan WHERE status_cucian = 'Disetrika') AS stage_disetrika,
                    (SELECT COALESCE(JSON_AGG(rr.lokasi_rak), '[]'::json)
                     FROM (SELECT DISTINCT lokasi_rak FROM pesanan
                           WHERE status_cucian = 'Siap Diambil' AND lokasi_rak IS NOT NULL AND lokasi_rak != ''
                           ORDER BY lokasi_rak ASC LIMIT 4) rr) AS ready_racks_json,
                    (SELECT COALESCE(JSON_AGG(JSON_BUILD_OBJECT('nama_metode', t.nama_metode, 'total', t.total)), '[]'::json)
                     FROM (
                         SELECT mp.nama_metode, COALESCE(SUM(pb.jumlah_bayar - pb.uang_kembalian), 0) AS total
                         FROM metode_pembayaran mp
                         CROSS JOIN p
                         LEFT JOIN pembayaran pb ON mp.id_metode = pb.id_metode AND DATE(pb.tanggal_pembayaran) BETWEEN p.s AND p.e
                         GROUP BY mp.id_metode, mp.nama_metode
                     ) t) AS payment_dist_json";
        $row = Database::fetch($sql, [
            's'  => $startDate,
            'e'  => $endDate,
            'ps' => $prevStart,
            'pe' => $prevEnd,
        ]) ?? [];

        $omzetToday = (float)($row['omzet_today'] ?? 0);
        $omzetYesterday = (float)($row['omzet_yesterday'] ?? 0);
        $growthPercent = 0.0;
        if ($omzetYesterday > 0) {
            $growthPercent = round((($omzetToday - $omzetYesterday) / $omzetYesterday) * 100, 1);
        } elseif ($omzetToday > 0) {
            $growthPercent = 100.0;
        }

        $readyRacks = json_decode((string)($row['ready_racks_json'] ?? '[]'), true);
        $paymentDist = json_decode((string)($row['payment_dist_json'] ?? '[]'), true);

        return [
            'metrics' => [
                'omzet_today'     => $omzetToday,
                'omzet_yesterday' => $omzetYesterday,
                'growth_percent'  => $growthPercent,
                'total_aktif'     => (int)($row['total_aktif'] ?? 0),
                'total_siap'      => (int)($row['total_siap'] ?? 0),
                'completed_today' => (int)($row['completed_today'] ?? 0),
                'total_piutang'   => (float)($row['total_piutang'] ?? 0),
            ],
            'omzet_period'    => (float)($row['omzet_period'] ?? 0),
            'paid_trx_period' => (int)($row['paid_trx_period'] ?? 0),
            'omzet_prev'      => (float)($row['omzet_prev'] ?? 0),
            'exp_period'      => (float)($row['exp_period'] ?? 0),
            'stage_counts'    => [
                'Antrean'   => (int)($row['stage_antrean'] ?? 0),
                'Dicuci'    => (int)($row['stage_dicuci'] ?? 0),
                'Disetrika' => (int)($row['stage_disetrika'] ?? 0),
            ],
            'ready_racks'     => is_array($readyRacks) ? $readyRacks : [],
            'total_orders'    => (int)($row['total_orders'] ?? 0),
            'unpaid_count'    => (int)($row['unpaid_count'] ?? 0),
            'unpaid_total'    => (float)($row['total_piutang'] ?? 0),
            'payment_dist'    => is_array($paymentDist) ? $paymentDist : [],
        ];
    }

    /**
     * Data grafik 14 hari terakhir (Omset vs Pengeluaran) dalam satu query.
     */
    public static function getChart14Days(): array {
        $days = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $days[$date] = [
                'tanggal'     => $date,
                'label'       => date('d M', strtotime($date)),
                'omset'       => 0,
                'pengeluaran' => 0
            ];
        }

        $sql = "SELECT 'omset' AS tipe, CAST(DATE(tanggal_pembayaran) AS text) AS tgl, SUM(jumlah_bayar - uang_kembalian) AS total
                FROM pembayaran
                WHERE tanggal_pembayaran >= CURRENT_DATE - INTERVAL '14 days'
                GROUP BY DATE(tanggal_pembayaran)
                UNION ALL
                SELECT 'pengeluaran' AS tipe, CAST(DATE(tanggal_pengeluaran) AS text) AS tgl, SUM(jumlah) AS total
                FROM pengeluaran
                WHERE tanggal_pengeluaran >= CURRENT_DATE - INTERVAL '14 days'
                GROUP BY DATE(tanggal_pengeluaran)";
        foreach (Database::query($sql) as $row) {
            $tgl = $row['tgl'];
            if (isset($days[$tgl]) && $row['tipe'] === 'pengeluaran') {
                $days[$tgl]['pengeluaran'] = (float)$row['total'];
            } elseif (isset($days[$tgl])) {
                $days[$tgl]['omset'] = (float)$row['total'];
            }
        }

        return array_values($days);
    }
}
