<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\View;
use App\Models\Pesanan;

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

        $overview = Pesanan::getDashboardOverview($startDate, $endDate, $prevStart, $prevEnd);
        $metrics = $overview['metrics'];
        $chartData = Pesanan::getChart14Days();
        $recentOrders = Pesanan::all(null, null, 4);

        $omzet = $overview['omzet_period'];
        $paidTrxCount = $overview['paid_trx_period'];
        $omzetPrev = $overview['omzet_prev'];

        $growthPercent = null;
        if ($omzetPrev > 0) {
            $growthPercent = round((($omzet - $omzetPrev) / $omzetPrev) * 100, 1);
        } elseif ($omzet > 0) {
            $growthPercent = 100.0;
        }

        $stageCounts = $overview['stage_counts'];
        $readyRacks = $overview['ready_racks'];
        $totalOrdersCount = $overview['total_orders'];
        // Jumlah cucian Siap Diambil yang belum dikabari WA (atau sudah lewat 24 jam) — sama dengan badge Topbar
        $unnotifiedWaCount = Pesanan::countUnnotifiedWa();
        $expToday = $overview['exp_period'];
        $unpaidCount = $overview['unpaid_count'];
        $unpaidTotal = $overview['unpaid_total'];

        // Dynamic Calculations
        $netProfit = $omzet - $expToday;
        $cashEfficiency = $omzet > 0 ? max(0, min(100, round(($netProfit / $omzet) * 100))) : ($expToday > 0 ? 0 : 100);

        // Payment method distribution pada periode aktif (Tunai vs Digital)
        $cashTotal = 0;
        $allPayTotal = 0;
        foreach ($overview['payment_dist'] as $pd) {
            $amt = (float)($pd['total'] ?? 0);
            $allPayTotal += $amt;
            if (stripos((string)($pd['nama_metode'] ?? ''), 'Tunai') !== false) {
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
