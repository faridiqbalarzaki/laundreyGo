<?php
namespace App\Controllers;

use App\Core\Helper;
use App\Core\View;
use App\Models\Pesanan;

class TrackingController {
    public function index(): void {
        $rawNota = trim($_GET['nota'] ?? '');
        $keyword = strtoupper(preg_replace('/\s+/', '', strip_tags($rawNota)));

        // Normalisasi input agar user cukup mengetik angka saja (tanpa LG- dan tanpa -)
        if (preg_match('/^[0-9]{6}-[0-9]{3,4}$/', $keyword)) {
            $keyword = 'LG-' . $keyword;
        } elseif (preg_match('/^([0-9]{6})([0-9]{3,4})$/', $keyword, $m)) {
            $keyword = 'LG-' . $m[1] . '-' . $m[2];
        }

        $inputSuffix = str_starts_with($keyword, 'LG-') ? substr($keyword, 3) : $keyword;
        $order = null;
        $error = null;
        $errorType = null;

        if (!empty($keyword)) {
            // Validasi format nomor nota standar LaundryGo (LG-YYMMDD-XXX) atau angka pendek lama
            if (!Helper::isValidInvoice($keyword)) {
                $error = "Format nomor nota '{$keyword}' tidak sesuai standar. Contoh format yang benar: LG-261114-001.";
                $errorType = 'invalid_format';
            } else {
                // Pencarian exact hanya berdasarkan ID Invoice resmi (mencegah data leak dan SQL Injection)
                $order = Pesanan::findWithDetails($keyword);

                if (!$order) {
                    $error = "Nomor nota '{$keyword}' tidak ditemukan di sistem. Pastikan nomor nota sesuai dengan yang tertera pada struk fisik kasir Anda.";
                    $errorType = 'not_found';
                } else {
                    $order['sla_info'] = Helper::calculateSla($order['tanggal_keluar']);
                }
            }
        }

        View::render('tracking/index', [
            'title'       => 'Lacak Status Cucian - LaundryGo Aqua',
            'keyword'     => $keyword,
            'inputSuffix' => $inputSuffix,
            'order'       => $order,
            'error'       => $error,
            'errorType'   => $errorType
        ], 'blank');
    }
}
