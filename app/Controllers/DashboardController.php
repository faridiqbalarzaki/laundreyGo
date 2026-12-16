<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\View;
use App\Core\Database;
use App\Models\Pesanan;
use App\Models\Pengeluaran;

class DashboardController {
    public function index(): void {
        Auth::requireLogin();

        // Petugas diarahkan ke lantai produksi, Kasir diarahkan ke Kasir POS
        if (Auth::isPetugas()) {
            Helper::redirect(Helper::url('produksi'));
        }
        if (Auth::isKasir()) {
            Helper::redirect(Helper::url('pos'));
        }

        $period = $_GET['period'] ?? 'hari';
        if (!in_array($period, ['hari', 'minggu', 'bulan'], true)) {
            $period = 'hari';
        }

        if ($period === 'minggu') {
            $startDate = date('Y-m-d', strtotime('-6 days'));
            $endDate = date('Y-m-d');
            $prevStart = date('Y-m-d', strtotime('-13 days'));
            $prevEnd = date('Y-m-d', strtotime('-7 days'));
            $periodLabel = '7 hari terakhir';
            $compareLabel = 'vs 7 hari lalu';
        } elseif ($period === 'bulan') {
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-d');
            $prevStart = date('Y-m-01', strtotime('first day of last month'));
            $prevEnd = date('Y-m-t', strtotime('last day of last month'));
            $periodLabel = 'Bulan ini';
            $compareLabel = 'vs bulan lalu';
        } else {
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
            $prevStart = date('Y-m-d', strtotime('-1 day'));
            $prevEnd = date('Y-m-d', strtotime('-1 day'));
            $periodLabel = 'Hari ini';
            $compareLabel = 'vs kemarin';
        }

        $metrics = Pesanan::getMetrics();
        $chartData = Pesanan::getChart14Days();
        $recentOrders = Pesanan::all(null, null, 4);

        // Omzet & jumlah transaksi lunas pada periode aktif
        $sqlOmzetNow = "SELECT COALESCE(SUM(jumlah_bayar - uang_kembalian), 0) AS total, COUNT(id_pembayaran) AS trx
                        FROM pembayaran
                        WHERE DATE(tanggal_pembayaran) BETWEEN :s AND :e";
        $omzetNowRow = Database::fetch($sqlOmzetNow, ['s' => $startDate, 'e' => $endDate]);
        $omzet = (float)($omzetNowRow['total'] ?? 0);
        $paidTrxCount = (int)($omzetNowRow['trx'] ?? 0);

        // Omzet periode pembanding sebelumnya
        $omzetPrevRow = Database::fetch($sqlOmzetNow, ['s' => $prevStart, 'e' => $prevEnd]);
        $omzetPrev = (float)($omzetPrevRow['total'] ?? 0);

        $growthPercent = null;
        if ($omzetPrev > 0) {
            $growthPercent = round((($omzet - $omzetPrev) / $omzetPrev) * 100, 1);
        } elseif ($omzet > 0) {
            $growthPercent = 100.0;
        }

        // Stage counts (real-time antrean aktif)
        $sqlStages = "SELECT status_cucian, COUNT(*) AS total FROM pesanan WHERE status_cucian IN ('Antrean', 'Dicuci', 'Disetrika') GROUP BY status_cucian";
        $resStages = Database::query($sqlStages);
        $stageCounts = ['Antrean' => 0, 'Dicuci' => 0, 'Disetrika' => 0];
        foreach ($resStages as $st) {
            $stageCounts[$st['status_cucian']] = (int)$st['total'];
        }

        // Ready racks
        $sqlRacks = "SELECT DISTINCT lokasi_rak FROM pesanan WHERE status_cucian = 'Siap Diambil' AND lokasi_rak IS NOT NULL AND lokasi_rak != '' ORDER BY lokasi_rak ASC LIMIT 4";
        $racks = Database::query($sqlRacks);
        $readyRacks = array_column($racks, 'lokasi_rak');

        // Total orders count (sesuai periode atau keseluruhan)
        $sqlTotalOrders = "SELECT COUNT(*) as total FROM pesanan";
        $totalOrdersCount = (int)(Database::fetch($sqlTotalOrders)['total'] ?? 0);

        // Jumlah cucian Siap Diambil yang belum dikabari WA (atau sudah lewat 24 jam)
        try {
            $sqlUnnotifiedWa = "SELECT COUNT(*) AS total
                                FROM pesanan
                                WHERE status_cucian = 'Siap Diambil'
                                AND (wa_notified_at IS NULL OR wa_notified_at <= CURRENT_TIMESTAMP - INTERVAL '24 hours')";
            $unnotifiedWaCount = (int)(Database::fetch($sqlUnnotifiedWa)['total'] ?? 0);
        } catch (\PDOException $e) {
            $unnotifiedWaCount = 0;
        }

        // Pengeluaran pada periode aktif
        $sqlExpPeriod = "SELECT COALESCE(SUM(jumlah), 0) AS total
                         FROM pengeluaran
                         WHERE DATE(tanggal_pengeluaran) BETWEEN :s AND :e";
        $expToday = (float)(Database::fetch($sqlExpPeriod, ['s' => $startDate, 'e' => $endDate])['total'] ?? 0);

        // Unpaid counts (real-time piutang aktif)
        $sqlUnpaid = "SELECT COUNT(*) as total_count, COALESCE(SUM(total_harga), 0) as total_nominal FROM pesanan WHERE status_pembayaran = 'Belum Lunas' AND status_cucian != 'Dibatalkan'";
        $unpaidInfo = Database::fetch($sqlUnpaid);
        $unpaidCount = (int)($unpaidInfo['total_count'] ?? 0);
        $unpaidTotal = (float)($unpaidInfo['total_nominal'] ?? 0);

        // Dynamic Calculations
        $netProfit = $omzet - $expToday;
        $cashEfficiency = $omzet > 0 ? max(0, min(100, round(($netProfit / $omzet) * 100))) : ($expToday > 0 ? 0 : 100);

        // Payment method distribution pada periode aktif (Tunai vs Digital)
        $sqlPaymentDist = "SELECT mp.nama_metode, COALESCE(SUM(pb.jumlah_bayar - pb.uang_kembalian), 0) AS total
                           FROM metode_pembayaran mp
                           LEFT JOIN pembayaran pb ON mp.id_metode = pb.id_metode AND DATE(pb.tanggal_pembayaran) BETWEEN :s AND :e
                           GROUP BY mp.id_metode, mp.nama_metode";
        $paymentDist = Database::query($sqlPaymentDist, ['s' => $startDate, 'e' => $endDate]);
        $cashTotal = 0;
        $allPayTotal = 0;
        foreach ($paymentDist as $pd) {
            $amt = (float)$pd['total'];
            $allPayTotal += $amt;
            if (stripos($pd['nama_metode'], 'Tunai') !== false) {
                $cashTotal += $amt;
            }
        }
        $cashPercent = $allPayTotal > 0 ? round(($cashTotal / $allPayTotal) * 100) : 0;

        View::render('dashboard/index', [
            'title'             => 'Dashboard',
            'subtitle'          => 'Ringkasan omset, antrean produksi, dan cucian siap diambil',
            'period'            => $period,
            'periodLabel'       => $periodLabel,
            'compareLabel'      => $compareLabel,
            'metrics'           => $metrics,
            'omzetPeriod'       => $omzet,
            'paidTrxCount'      => $paidTrxCount,
            'growthPercent'     => $growthPercent,
            'chartData'         => $chartData,
            'recentOrders'      => $recentOrders,
            'stageCounts'       => $stageCounts,
            'readyRacks'        => $readyRacks,
            'totalOrdersCount'  => $totalOrdersCount,
            'unnotifiedWaCount' => $unnotifiedWaCount,
            'expToday'          => $expToday,
            'unpaidCount'       => $unpaidCount,
            'unpaidTotal'       => $unpaidTotal,
            'netProfit'         => $netProfit,
            'cashEfficiency'    => $cashEfficiency,
            'cashPercent'       => $cashPercent,
            'hasPeriodPayment'  => $allPayTotal > 0,
        ]);
    }
}
