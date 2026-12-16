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
        $totalAktif = 0;

        foreach ($active as $order) {
            $sla = Helper::calculateSla($order['tanggal_keluar'] ?? null);
            $isKilat = Helper::isTrue($order['is_kilat'] ?? false);

            $items = json_decode($order['items_json'] ?? '[]', true);
            if (!is_array($items) || empty($items)) {
                $items = [[
                    'id_detail'    => '0',
                    'nama_layanan' => $order['nama_layanan'] ?? 'Layanan',
                    'jumlah'       => $order['total_berat'] ?? 1,
                    'satuan'       => $order['satuan'] ?? 'kg',
                    'status_item'  => $order['status_cucian'] ?? 'Antrean',
                ]];
            }

            foreach ($items as $it) {
                $rawStatus = (string)($it['status_item'] ?? $order['status_cucian'] ?? 'Antrean');
                $parts = explode('|', $rawStatus, 2);
                $statusLower = strtolower(trim($parts[0]));
                $rak = trim($parts[1] ?? '');
                if ($rak === 'N/A' || $rak === '-') {
                    $rak = '';
                }

                // Pemetaan tahap sama persis dengan kartu lantai produksi petugas.
                if (in_array($statusLower, ['antrean', 'diterima'], true)) {
                    $stage = 'Antrean';
                } elseif ($statusLower === 'dicuci') {
                    $stage = 'Dicuci';
                } elseif ($statusLower === 'disetrika') {
                    $stage = 'Disetrika';
                } elseif (in_array($statusLower, ['siap diambil', 'selesai', 'sudah diambil'], true)) {
                    $stage = 'Siap Diambil';
                } else {
                    $stage = '';
                }
                if ($stage === '') {
                    continue;
                }

                $row = [
                    'cardKey'        => $order['id_pesanan'] . '_' . ($it['id_detail'] ?? '0'),
                    'id_pesanan'     => $order['id_pesanan'],
                    'nama_pelanggan' => $order['nama_pelanggan'],
                    'no_telepon'     => $order['no_telepon'],
                    'nama_layanan'   => $it['nama_layanan'] ?? ($order['nama_layanan'] ?? '-'),
                    'daftar_layanan' => $it['nama_layanan'] ?? ($order['daftar_layanan'] ?? '-'),
                    'total_berat'    => (float)($it['jumlah'] ?? 1),
                    'satuan'         => $it['satuan'] ?? ($order['satuan'] ?? ''),
                    'lokasi_rak'     => $rak,
                    'is_kilat'       => $isKilat,
                    'status_cucian'  => $stage,
                    'sla'            => $sla,
                ];

                if ($stage === 'Antrean') {
                    $listAntrean[] = $row;
                } elseif ($stage === 'Dicuci') {
                    $listDicuci[] = $row;
                } elseif ($stage === 'Disetrika') {
                    $listDisetrika[] = $row;
                } else {
                    $listSiapDiambil[] = $row;
                }
                $totalAktif++;
            }
        }

        View::render('pesanan/aktif', [
            'title'         => 'Pesanan Aktif - LaundryGo',
            'listAntrean'   => $listAntrean,
            'listDicuci'    => $listDicuci,
            'listDisetrika' => $listDisetrika,
            'listSiapDiambil' => $listSiapDiambil,
            'totalAktif'    => $totalAktif,
            'subtitle'      => 'Pantau cucian yang sedang berjalan di lantai produksi'
        ], 'app');
    }
}
