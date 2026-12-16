<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Helper;
use App\Core\View;

class LaporanController {
    public function index(): void {
        Auth::requireRole(['Admin']);

        $isCustom = !empty($_GET['custom_date']) || (!empty($_GET['start']) && !empty($_GET['end']));
        $period = $isCustom ? 'custom' : ($_GET['period'] ?? 'bulan');

        if ($period === 'hari') {
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
        } elseif ($period === 'minggu') {
            $startDate = date('Y-m-d', strtotime('-7 days'));
            $endDate = date('Y-m-d');
        } elseif ($period === 'custom') {
            $startDate = trim($_GET['start'] ?? date('Y-m-01'));
            $endDate = trim($_GET['end'] ?? date('Y-m-d'));
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
                $startDate = date('Y-m-01');
            }
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
                $endDate = date('Y-m-d');
            }
            if ($startDate > $endDate) {
                [$startDate, $endDate] = [$endDate, $startDate];
            }
        } else {
            $period = 'bulan';
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-d');
        }

        // 1-2. Omzet, pengeluaran periode, dan piutang dalam satu query
        $sqlSummary = "WITH p AS (
                           SELECT CAST(:start AS date) AS s, CAST(:end AS date) AS e
                       )
                       SELECT
                           (SELECT COALESCE(SUM(pb.jumlah_bayar - pb.uang_kembalian), 0) FROM pembayaran pb, p WHERE DATE(pb.tanggal_pembayaran) BETWEEN p.s AND p.e) AS total_omzet,
                           (SELECT COUNT(pb.id_pembayaran) FROM pembayaran pb, p WHERE DATE(pb.tanggal_pembayaran) BETWEEN p.s AND p.e) AS total_transaksi,
                           (SELECT COALESCE(SUM(pg.jumlah), 0) FROM pengeluaran pg, p WHERE DATE(pg.tanggal_pengeluaran) BETWEEN p.s AND p.e) AS total_exp,
                           (SELECT COUNT(pg.id_pengeluaran) FROM pengeluaran pg, p WHERE DATE(pg.tanggal_pengeluaran) BETWEEN p.s AND p.e) AS total_catatan,
                           (SELECT COALESCE(SUM(ps.total_harga), 0) FROM pesanan ps WHERE LOWER(ps.status_pembayaran) != 'lunas' AND ps.status_cucian != 'Dibatalkan') AS total_piutang,
                           (SELECT COUNT(ps.id_pesanan) FROM pesanan ps WHERE LOWER(ps.status_pembayaran) != 'lunas' AND ps.status_cucian != 'Dibatalkan') AS jumlah_piutang";
        $summary = Database::fetch($sqlSummary, ['start' => $startDate, 'end' => $endDate]) ?? [];
        $totalOmzet = (float)($summary['total_omzet'] ?? 0);
        $totalTransaksi = (int)($summary['total_transaksi'] ?? 0);
        $totalPengeluaran = (float)($summary['total_exp'] ?? 0);
        $totalCatatanExp = (int)($summary['total_catatan'] ?? 0);

        // 3. Laba Bersih & Margin
        $labaBersih = $totalOmzet - $totalPengeluaran;
        $margin = $totalOmzet > 0 ? max(0, min(100, round(($labaBersih / $totalOmzet) * 100))) : 0;

        // 4. Breakdown per Metode Pembayaran (Ensure Tunai, E-Wallet, Transfer bank)
        $sqlMetode = "SELECT mp.nama_metode, 
                             COALESCE(SUM(pb.jumlah_bayar - pb.uang_kembalian), 0) AS total,
                             COUNT(pb.id_pembayaran) AS jumlah_trx
                      FROM metode_pembayaran mp
                      LEFT JOIN pembayaran pb ON mp.id_metode = pb.id_metode 
                           AND DATE(pb.tanggal_pembayaran) BETWEEN :start AND :end
                      GROUP BY mp.id_metode, mp.nama_metode
                      ORDER BY total DESC";
        $breakdownMetode = Database::query($sqlMetode, ['start' => $startDate, 'end' => $endDate]);

        // 5. Piutang (dari query ringkasan di atas)
        $totalBelumLunas = (float)($summary['total_piutang'] ?? 0);
        $jumlahBelumLunas = (int)($summary['jumlah_piutang'] ?? 0);

        // 6. Rincian Pengeluaran pada periode terpilih (untuk Modal Laporan Akhir Bulan & Ekspor)
        $sqlExpList = "SELECT p.id_pengeluaran, p.tanggal_pengeluaran, p.keterangan, p.jumlah, kp.nama_kategori
                       FROM pengeluaran p
                       LEFT JOIN kategori_pengeluaran kp ON p.id_kategori_pengeluaran = kp.id_kategori_pengeluaran
                       WHERE DATE(p.tanggal_pengeluaran) BETWEEN :start AND :end
                       ORDER BY p.tanggal_pengeluaran DESC, p.id_pengeluaran DESC";
        $daftarPengeluaran = Database::query($sqlExpList, ['start' => $startDate, 'end' => $endDate]);

        View::render('laporan/index', [
            'title'             => 'Laporan Keuangan',
            'subtitle'          => 'Omset transaksi nyata, total pengeluaran belanja, laba bersih, dan pantauan piutang',
            'startDate'         => $startDate,
            'endDate'           => $endDate,
            'period'            => $period,
            'totalOmzet'        => $totalOmzet,
            'totalTransaksi'    => $totalTransaksi,
            'totalPengeluaran'  => $totalPengeluaran,
            'totalCatatanExp'   => $totalCatatanExp,
            'labaBersih'        => $labaBersih,
            'margin'            => $margin,
            'breakdownMetode'   => $breakdownMetode,
            'totalBelumLunas'      => $totalBelumLunas,
            'jumlahBelumLunas'     => $jumlahBelumLunas,
            'daftarPengeluaran' => $daftarPengeluaran
        ]);
    }
}
