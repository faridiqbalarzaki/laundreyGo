<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\View;
use App\Models\Pesanan;

class PesananAktifController {
    public function index(): void {
        Auth::requireRole(['Admin']);

        $active = Pesanan::getAntreanProduksi();

        $listAntrean = [];
        $listDicuci = [];
        $listDisetrika = [];
        $listSiapDiambil = [];

        foreach ($active as &$item) {
            $item['status_cucian'] = explode('|', $item['status_item'] ?? 'Antrean')[0];
            $item['sla'] = Helper::calculateSla($item['tanggal_keluar'] ?? null);
            if ($item['status_cucian'] === 'Antrean') {
                $listAntrean[] = $item;
            } elseif ($item['status_cucian'] === 'Dicuci') {
                $listDicuci[] = $item;
            } elseif ($item['status_cucian'] === 'Disetrika') {
                $listDisetrika[] = $item;
            } elseif ($item['status_cucian'] === 'Siap Diambil') {
                $listSiapDiambil[] = $item;
            }
        }

        View::render('pesanan/aktif', [
            'title'         => 'Pesanan Aktif - LaundryGo',
            'listAntrean'   => $listAntrean,
            'listDicuci'    => $listDicuci,
            'listDisetrika' => $listDisetrika,
            'listSiapDiambil' => $listSiapDiambil,
            'totalAktif'    => count($active),
            'subtitle'      => 'Pantau cucian yang sedang berjalan di lantai produksi'
        ], 'app');
    }
}
