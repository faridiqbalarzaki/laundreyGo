<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\View;
use App\Models\Pelanggan;

class PelangganController {
    public function index(): void {
        Auth::requireRole(['Admin', 'Kasir']);

        $showArchived = Auth::isAdmin() && (($_GET['show_archived'] ?? '') === '1');
        $pelanggan = Pelanggan::all($showArchived);
        $archivedCount = Auth::isAdmin() ? Pelanggan::countArchived() : 0;

        View::render('pelanggan/index', [
            'title'         => 'Data Pelanggan - LaundryGo',
            'pelanggan'     => $pelanggan,
            'showArchived'  => $showArchived,
            'archivedCount' => $archivedCount
        ]);
    }

    public function store(): void {
        Auth::requireRole(['Admin', 'Kasir']);

        $nama = trim(preg_replace('/\s+/', ' ', strip_tags($_POST['nama_pelanggan'] ?? '')));
        $rawTelp = trim($_POST['no_telepon'] ?? '');

        if (empty($nama) || empty($rawTelp)) {
            Helper::setFlash('error', 'Nama dan nomor telepon pelanggan wajib diisi.');
            Helper::redirect(Helper::url('pelanggan'));
        }

        // Validasi format nama: minimal 2 karakter, hanya huruf, spasi, titik, apostrof, strip
        if (mb_strlen($nama) < 2 || mb_strlen($nama) > 100 || !preg_match('/^[a-zA-Z\s\.\'\-]+$/u', $nama)) {
            Helper::setFlash('error', 'Nama pelanggan tidak valid. Hanya boleh berupa huruf, spasi, titik, atau tanda hubung (min 2 karakter).');
            Helper::redirect(Helper::url('pelanggan'));
        }

        // Validasi nomor telepon Indonesia (+62 / 62 / 08, 10-15 digit)
        if (!Helper::isValidPhone($rawTelp)) {
            Helper::setFlash('error', 'Nomor telepon tidak valid. Masukkan nomor HP Indonesia yang benar (contoh: 08123456789 atau +628123456789).');
            Helper::redirect(Helper::url('pelanggan'));
        }

        $telp = Helper::normalizePhone($rawTelp);

        $dup = Pelanggan::findByPhone($telp);
        if ($dup) {
            Helper::setFlash('error', "Nomor HP {$telp} sudah terdaftar atas nama {$dup['nama_pelanggan']}.");
            Helper::redirect(Helper::url('pelanggan'));
        }

        // Cegah duplikat identik (nama + nomor), termasuk pelanggan yang sudah diarsipkan
        $dupIdentity = Pelanggan::findByNameAndPhone($nama, $telp);
        if ($dupIdentity) {
            Helper::setFlash('error', "Pelanggan \"{$nama}\" dengan nomor {$telp} sudah ada dalam data (termasuk arsip).");
            Helper::redirect(Helper::url('pelanggan'));
        }

        $id = Pelanggan::create([
            'nama_pelanggan' => $nama,
            'no_telepon'     => $telp
        ]);

        Helper::setFlash('success', "Pelanggan {$nama} berhasil ditambahkan!");
        Helper::redirect(Helper::url('pelanggan'));
    }

    public function update(): void {
        Auth::requireRole(['Admin', 'Kasir']);

        $id = Helper::sanitize($_POST['id_pelanggan'] ?? '');
        $nama = trim(preg_replace('/\s+/', ' ', strip_tags($_POST['nama_pelanggan'] ?? '')));
        $rawTelp = trim($_POST['no_telepon'] ?? '');

        if (empty($id) || empty($nama) || empty($rawTelp)) {
            Helper::setFlash('error', 'Semua data wajib diisi dengan benar.');
            Helper::redirect(Helper::url('pelanggan'));
        }

        // Validasi format nama
        if (mb_strlen($nama) < 2 || mb_strlen($nama) > 100 || !preg_match('/^[a-zA-Z\s\.\'\-]+$/u', $nama)) {
            Helper::setFlash('error', 'Nama pelanggan tidak valid. Hanya boleh berupa huruf, spasi, titik, atau tanda hubung (min 2 karakter).');
            Helper::redirect(Helper::url('pelanggan'));
        }

        // Validasi nomor telepon
        if (!Helper::isValidPhone($rawTelp)) {
            Helper::setFlash('error', 'Nomor telepon tidak valid. Masukkan nomor HP Indonesia yang benar (contoh: 08123456789).');
            Helper::redirect(Helper::url('pelanggan'));
        }

        $telp = Helper::normalizePhone($rawTelp);

        $dup = Pelanggan::findByPhone($telp, $id);
        if ($dup) {
            Helper::setFlash('error', "Nomor HP {$telp} sudah digunakan oleh pelanggan lain ({$dup['nama_pelanggan']}).");
            Helper::redirect(Helper::url('pelanggan'));
        }

        // Cegah duplikat identik (nama + nomor), termasuk pelanggan yang sudah diarsipkan
        $dupIdentity = Pelanggan::findByNameAndPhone($nama, $telp, $id);
        if ($dupIdentity) {
            Helper::setFlash('error', "Pelanggan \"{$nama}\" dengan nomor {$telp} sudah ada dalam data (termasuk arsip).");
            Helper::redirect(Helper::url('pelanggan'));
        }

        Pelanggan::update($id, [
            'nama_pelanggan' => $nama,
            'no_telepon'     => $telp
        ]);

        Helper::setFlash('success', "Data pelanggan {$nama} berhasil diperbarui!");
        Helper::redirect(Helper::url('pelanggan'));
    }

    /**
     * Logika Hapus / Arsip Cerdas:
     * - 0 riwayat pesanan -> Hapus permanen dari database
     * - Masih ada pesanan aktif / belum lunas -> Tolak dengan alasan jelas
     * - Punya riwayat transaksi selesai & lunas -> Arsipkan (status_aktif = 0) agar arsip nota & omzet tetap utuh
     */
    public function delete(): void {
        Auth::requireRole(['Admin']);

        $id = Helper::sanitize($_POST['id_pelanggan'] ?? '');
        if (!$id) {
            Helper::redirect(Helper::url('pelanggan'));
        }

        $cust = Pelanggan::findById($id);
        if (!$cust) {
            Helper::setFlash('error', 'Data pelanggan tidak ditemukan.');
            Helper::redirect(Helper::url('pelanggan'));
        }

        $name = $cust['nama_pelanggan'];
        $totalOrder = (int)($cust['total_order'] ?? 0);
        $activeOrders = (int)($cust['active_order_count'] ?? 0);
        $unpaidOrders = (int)($cust['unpaid_order_count'] ?? 0);

        if ($totalOrder === 0) {
            try {
                Pelanggan::delete($id);
                Helper::setFlash('success', "Pelanggan {$name} berhasil dihapus permanen.");
            } catch (\PDOException $e) {
                Helper::setFlash('error', "Gagal menghapus pelanggan {$name}.");
            }
            Helper::redirect(Helper::url('pelanggan'));
        }

        if ($activeOrders > 0 || $unpaidOrders > 0) {
            $reasons = [];
            if ($activeOrders > 0) $reasons[] = "{$activeOrders} pesanan masih aktif";
            if ($unpaidOrders > 0) $reasons[] = "{$unpaidOrders} tagihan belum lunas";
            Helper::setFlash('error', "Pelanggan {$name} tidak dapat diarsipkan karena masih memiliki " . implode(' dan ', $reasons) . '.');
            Helper::redirect(Helper::url('pelanggan'));
        }

        // Semua pesanan sudah selesai & lunas -> Soft-archive agar laporan keuangan tidak rusak
        Pelanggan::archive($id);
        Helper::setFlash('success', "Pelanggan {$name} telah diarsipkan (disembunyikan dari daftar & POS, {$totalOrder} riwayat transaksi tetap aman).");
        Helper::redirect(Helper::url('pelanggan'));
    }

    public function restore(): void {
        Auth::requireRole(['Admin']);

        $id = Helper::sanitize($_POST['id_pelanggan'] ?? '');
        if ($id) {
            $cust = Pelanggan::findById($id);
            if ($cust) {
                Pelanggan::restore($id);
                Helper::setFlash('success', "Pelanggan {$cust['nama_pelanggan']} berhasil dipulihkan ke daftar aktif!");
            }
        }

        Helper::redirect(Helper::url('pelanggan', ['show_archived' => '1']));
    }

    public function history(): void {
        Auth::requireRole(['Admin', 'Kasir']);
        $id = $_GET['id'] ?? '';
        $customer = Pelanggan::findById($id);
        if (!$customer) {
            Helper::jsonResponse(['success' => false, 'message' => 'Pelanggan tidak ditemukan'], 404);
        }

        $orders = Pelanggan::getOrderHistory($id);
        Helper::jsonResponse(['success' => true, 'customer' => $customer, 'orders' => $orders]);
    }
}
