<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\View;
use App\Models\Pesanan;

/**
 * Halaman khusus Admin: monitoring Pesanan Aktif.
 * Sumber data identik dengan lantai produksi petugas (Pesanan::getAntreanProduksi),
 * tetapi disajikan sebagai tampilanMonitoring read-only untuk Admin.
 */
class PesananAktifController {
    public function index(): void {
        Auth::requireRole(['Admin']);

        $active = Pesanan::getAntreanProduksi();

        $listAntrean = [];
        $listDicuci = [];
        $listDisetrika = [];

        foreach ($active as $item) {
            $item['sla'] = Helper::calculateSla($item['tanggal_keluar'] ?? null);
            if ($item['status_cucian'] === 'Antrean') {
                $listAntrean[] = $item;
            } elseif ($item['status_cucian'] === 'Dicuci') {
                $listDicuci[] = $item;
            } elseif ($item['status_cucian'] === 'Disetrika') {
                $listDisetrika[] = $item;
            }
        }

        View::render('pesanan/aktif', [
            'title'         => 'Pesanan Aktif - LaundryGo',
            'orders'        => $active,
            'listAntrean'   => $listAntrean,
            'listDicuci'    => $listDicuci,
            'listDisetrika' => $listDisetrika,
            'totalAktif'    => count($active),
            'subtitle'      => 'Pantau cucian yang sedang berjalan di lantai produksi (data langsung dari petugas)'
        ], 'app');
    }
}
