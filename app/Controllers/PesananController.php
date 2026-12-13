<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\View;
use App\Models\Pesanan;
use App\Models\LogAktivitas;

class PesananController {
    public function index(): void {
        Auth::requireLogin();

        $status = $_GET['status'] ?? 'Semua';
        $keyword = $_GET['q'] ?? ($_GET['keyword'] ?? '');

        $orders = Pesanan::all($status, '');

        View::render('pesanan/index', [
            'title'   => 'Daftar Pesanan - LaundryGo',
            'orders'  => $orders,
            'status'  => $status,
            'keyword' => $keyword
        ]);
    }

    /**
     * Halaman Cucian Selesai & Rak Pengambilan
     */
    public function selesai(): void {
        Auth::requireRole(['Kasir']);

        $rak = $_GET['rak'] ?? 'Semua';
        $tab = $_GET['tab'] ?? 'aktif';
        if (!in_array($tab, ['aktif', 'riwayat', 'semua'], true)) {
            $tab = 'aktif';
        }
        $orders = Pesanan::getSiapAmbil($rak, $tab);

        // Nota yang baru saja dilunasi (sekali tampil)
        $receiptShareOrder = $_SESSION['receipt_share_order'] ?? null;
        unset($_SESSION['receipt_share_order']);

        View::render('pesanan/selesai', [
            'title'      => 'Siap Diambil & Rak - LaundryGo',
            'orders'     => $orders,
            'activeRak'  => $rak,
            'currentTab' => $tab,
            'receiptShareOrder' => $receiptShareOrder
        ]);
    }

    /**
     * Detail Pesanan (JSON untuk Drawer Interaktif)
     */
    public function detail(): void {
        Auth::requireLogin();
        $id = $_GET['id'] ?? '';
        $order = Pesanan::findWithDetails($id);

        if (!$order) {
            Helper::jsonResponse(['success' => false, 'message' => 'Pesanan tidak ditemukan'], 404);
        }

        // Hitung SLA countdown
        $order['sla_info'] = Helper::calculateSla($order['tanggal_keluar']);
        $order['tanggal_masuk_formatted'] = Helper::formatDate($order['tanggal_masuk'], true);
        $order['tanggal_keluar_formatted'] = Helper::formatDate($order['tanggal_keluar'], true);
        $order['total_harga_formatted'] = Helper::rupiah($order['total_harga']);

        Helper::jsonResponse(['success' => true, 'data' => $order]);
    }

    /**
     * Update Status Pesanan (Diterima, Dicuci, Disetrika, Siap Diambil, Selesai, Dibatalkan)
     */
    public function updateStatus(): void {
        Auth::requireLogin();

        $id = Helper::sanitize($_POST['id_pesanan'] ?? '');
        $status = Helper::sanitize($_POST['status_cucian'] ?? '');
        $catatan = Helper::sanitize($_POST['keterangan'] ?? '');
        $rak = isset($_POST['lokasi_rak']) ? Helper::sanitize($_POST['lokasi_rak']) : null;
        $isAjax = !empty($_POST['ajax']) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

        if (empty($id) || empty($status)) {
            if ($isAjax) {
                Helper::jsonResponse(['success' => false, 'message' => 'Data update status tidak lengkap.'], 400);
            }
            Helper::setFlash('error', 'Data update status tidak lengkap.');
            Helper::redirect(Helper::url('pesanan'));
        }

        // Jika status diubah/diundur ke tahapan sebelum Siap Diambil, pastikan rak dikosongkan
        if (in_array($status, ['Antrean', 'Dicuci', 'Disetrika'], true) && empty($rak)) {
            $rak = 'clear';
        }

        if (empty($catatan)) {
            $catatan = "Pembaruan status pesanan ke {$status} oleh petugas";
        }

        $success = Pesanan::updateStatus($id, $status, Auth::id(), $catatan, $rak);

        if ($success) {
            LogAktivitas::log('Update Status Pesanan', "Pesanan {$id} diubah ke {$status}", Auth::id());
            if ($isAjax) {
                Helper::jsonResponse(['success' => true, 'message' => "Status pesanan {$id} berhasil diubah ke {$status}."]);
            }
            Helper::setFlash('success', "Status pesanan {$id} berhasil diubah ke {$status}.");
        } else {
            if ($isAjax) {
                Helper::jsonResponse(['success' => false, 'message' => "Gagal memperbarui status pesanan {$id}."], 500);
            }
            Helper::setFlash('error', "Gagal memperbarui status pesanan {$id}.");
        }

        // Kembali ke halaman perujuk aman (whitelist)
        $allowedRedirects = ['pesanan', 'produksi', 'dashboard', 'pos', 'selesai'];
        $redirectPage = in_array($_POST['redirect_to'] ?? '', $allowedRedirects, true) ? $_POST['redirect_to'] : 'pesanan';
        if ($redirectPage === 'selesai') {
            Helper::redirect(Helper::url('pesanan', ['action' => 'selesai']));
        }
        Helper::redirect(Helper::url($redirectPage));
    }

    /**
     * Pengambilan Cucian & Pelunasan Kasir
     */
    public function ambil(): void {
        Auth::requireRole(['Kasir']);

        $id = Helper::sanitize($_POST['id_pesanan'] ?? '');
        $order = Pesanan::findById($id);

        if (!$order) {
            Helper::setFlash('error', 'Pesanan tidak ditemukan.');
            Helper::redirect(Helper::url('pesanan', ['action' => 'selesai']));
        }

        // Jika belum lunas, proses pembayaran pelunasan
        if ($order['status_pembayaran'] !== 'Lunas') {
            $bayar = (float)($_POST['jumlah_bayar'] ?? $order['total_harga']);
            $metode = $_POST['id_metode'] ?? 'MET-01';
            if (!in_array($metode, ['MET-01', 'MET-02', 'MET-03'], true)) {
                $metode = 'MET-01';
            }
            $kembali = max(0, $bayar - (float)$order['total_harga']);

            $paid = Pesanan::bayarPelunasan($id, $bayar, $kembali, $metode, Auth::id());
            if (!$paid) {
                Helper::setFlash('error', "Gagal memproses pelunasan pesanan {$id}.");
                Helper::redirect(Helper::url('pesanan', ['action' => 'selesai']));
            }

            // Tandai agar halaman Siap Diambil otomatis menampilkan nota lunas (gambar) untuk dikirim ke WA
            $_SESSION['receipt_share_order'] = $id;

            if (!empty($_POST['pay_only'])) {
                LogAktivitas::log('Pelunasan Pesanan', "Pesanan {$id} dilunasi di rak pengambilan", Auth::id());
                Helper::setFlash('success', "Pembayaran pesanan {$id} berhasil dilunasi! Silakan klik Serahkan untuk menyerahkan cucian.");
                Helper::redirect(Helper::url('pesanan', ['action' => 'selesai']));
            }
        }

        // Update status menjadi 'Selesai' (Sudah diambil pelanggan)
        Pesanan::updateStatus($id, 'Selesai', Auth::id(), 'Pesanan telah diambil oleh pelanggan');

        LogAktivitas::log('Pengambilan Pesanan', "Pesanan {$id} diambil oleh pelanggan", Auth::id());
        Helper::setFlash('success', "Pesanan {$id} berhasil diserahkan ke pelanggan dan diarsipkan ke Daftar Pesanan.");
        Helper::redirect(Helper::url('pesanan', ['action' => 'selesai']));
    }

    /**
     * Endpoint AJAX untuk mencatat waktu klik "Kabari WA" pada pesanan Siap Diambil.
     * Tombol Kabari WA akan disembunyikan otomatis selama 24 jam, lalu muncul kembali
     * jika cucian belum diserahkan melewati 24 jam.
     */
    public function catatNotifWa(): void {
        Auth::requireRole(['Admin', 'Kasir']);

        $rawInput = file_get_contents('php://input');
        $jsonData = json_decode($rawInput, true);
        $input = is_array($jsonData) ? $jsonData : $_POST;

        $id = Helper::sanitize($input['id_pesanan'] ?? '');
        if ($id === '') {
            Helper::jsonResponse(['success' => false, 'message' => 'ID pesanan wajib disertakan.'], 400);
        }

        $notifiedAt = Pesanan::markWaNotified($id);
        if (!$notifiedAt) {
            Helper::jsonResponse(['success' => false, 'message' => 'Pesanan tidak ditemukan atau tidak berstatus Siap Diambil.'], 404);
        }

        $ts = strtotime($notifiedAt) ?: time();
        LogAktivitas::log('Notifikasi WA', "Mengirim kabar WhatsApp pengambilan cucian untuk nota {$id}", Auth::id());

        Helper::jsonResponse([
            'success'      => true,
            'id_pesanan'   => $id,
            'notified_at'  => $notifiedAt,
            'notified_ts'  => $ts,
            'time_label'   => date('H:i', $ts),
            'full_label'   => date('d M Y, H:i', $ts) . ' WIB'
        ]);
    }
}
