<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Helper;

class Pelanggan {
    public static function all(bool $includeArchived = false): array {
        $whereClause = $includeArchived ? '' : 'WHERE COALESCE(p.status_aktif, 1) = 1';
        $sql = "SELECT p.*,
                       COALESCE(p.status_aktif, 1) AS status_aktif,
                       COUNT(ps.id_pesanan) AS total_order,
                       COALESCE(SUM(ps.total_harga), 0) AS total_belanja,
                       MAX(ps.tanggal_masuk) AS order_terakhir,
                       COUNT(CASE WHEN ps.status_cucian IN ('Antrean', 'Dicuci', 'Disetrika', 'Siap Diambil') THEN 1 END) AS active_order_count,
                       COUNT(CASE WHEN LOWER(COALESCE(ps.status_pembayaran, '')) != 'lunas' AND ps.status_cucian != 'Dibatalkan' THEN 1 END) AS unpaid_order_count
                FROM pelanggan p
                LEFT JOIN pesanan ps ON p.id_pelanggan = ps.id_pelanggan
                {$whereClause}
                GROUP BY p.id_pelanggan, p.nama_pelanggan, p.no_telepon, p.status_aktif
                ORDER BY COALESCE(p.status_aktif, 1) DESC, p.id_pelanggan ASC";
        return Database::query($sql);
    }

    public static function countArchived(): int {
        $row = Database::fetch("SELECT COUNT(*) AS cnt FROM pelanggan WHERE COALESCE(status_aktif, 1) = 0");
        return (int)($row['cnt'] ?? 0);
    }

    public static function findById(string $id): ?array {
        $sql = "SELECT p.*,
                       COALESCE(p.status_aktif, 1) AS status_aktif,
                       COUNT(ps.id_pesanan) AS total_order,
                       COUNT(CASE WHEN ps.status_cucian IN ('Antrean', 'Dicuci', 'Disetrika', 'Siap Diambil') THEN 1 END) AS active_order_count,
                       COUNT(CASE WHEN LOWER(COALESCE(ps.status_pembayaran, '')) != 'lunas' AND ps.status_cucian != 'Dibatalkan' THEN 1 END) AS unpaid_order_count
                FROM pelanggan p
                LEFT JOIN pesanan ps ON p.id_pelanggan = ps.id_pelanggan
                WHERE p.id_pelanggan = :id
                GROUP BY p.id_pelanggan, p.nama_pelanggan, p.no_telepon, p.status_aktif";
        return Database::fetch($sql, ['id' => $id]);
    }


    /**
     * Cek duplikat nama + nomor telepon (semua status, termasuk yang diarsipkan).
     * Dipakai untuk mencegah pelanggan ganda dengan identitas identik.
     */
    public static function findByNameAndPhone(string $nama, string $telp, ?string $excludeId = null): ?array {
        $sql = "SELECT * FROM pelanggan WHERE nama_pelanggan = :nama AND no_telepon = :telp";
        $params = ['nama' => $nama, 'telp' => $telp];
        if ($excludeId !== null && $excludeId !== '') {
            $sql .= " AND id_pelanggan != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        $sql .= " LIMIT 1";
        return Database::fetch($sql, $params);
    }

    public static function findByPhone(string $phone, ?string $excludeId = null): ?array {
        $clean = trim($phone);
        if ($clean === '' || $clean === '-') {
            return null;
        }
        $sql = "SELECT * FROM pelanggan WHERE no_telepon = :telp AND COALESCE(status_aktif, 1) = 1";
        $params = ['telp' => $clean];
        if ($excludeId !== null && $excludeId !== '') {
            $sql .= " AND id_pelanggan != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        $sql .= " LIMIT 1";
        return Database::fetch($sql, $params);
    }

    public static function search(string $keyword): array {
        $sql = "SELECT * FROM pelanggan
                WHERE COALESCE(status_aktif, 1) = 1
                  AND (nama_pelanggan ILIKE :kw OR no_telepon ILIKE :kw)
                ORDER BY nama_pelanggan ASC LIMIT 20";
        return Database::query($sql, ['kw' => '%' . $keyword . '%']);
    }

    public static function create(array $data): string {
        $id = Helper::generateId('PEL-', 'pelanggan', 'id_pelanggan', 3);
        $sql = "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_telepon, status_aktif)
                VALUES (:id, :nama, :telp, 1)";
        Database::execute($sql, [
            'id'   => $id,
            'nama' => $data['nama_pelanggan'],
            'telp' => $data['no_telepon']
        ]);
        return $id;
    }

    public static function update(string $id, array $data): bool {
        $sql = "UPDATE pelanggan
                SET nama_pelanggan = :nama, no_telepon = :telp
                WHERE id_pelanggan = :id";
        return Database::execute($sql, [
            'id'   => $id,
            'nama' => $data['nama_pelanggan'],
            'telp' => $data['no_telepon']
        ]);
    }

    public static function archive(string $id): bool {
        return Database::execute("UPDATE pelanggan SET status_aktif = 0 WHERE id_pelanggan = :id", ['id' => $id]);
    }

    public static function restore(string $id): bool {
        return Database::execute("UPDATE pelanggan SET status_aktif = 1 WHERE id_pelanggan = :id", ['id' => $id]);
    }

    public static function delete(string $id): bool {
        $sql = "DELETE FROM pelanggan WHERE id_pelanggan = :id";
        return Database::execute($sql, ['id' => $id]);
    }

    public static function getOrderHistory(string $id): array {
        $sql = "SELECT ps.*,
                       (SELECT COUNT(*) FROM detail_pesanan d WHERE d.id_pesanan = ps.id_pesanan) AS jumlah_item
                FROM pesanan ps
                WHERE ps.id_pelanggan = :id
                ORDER BY ps.tanggal_masuk DESC";
        return Database::query($sql, ['id' => $id]);
    }
}
