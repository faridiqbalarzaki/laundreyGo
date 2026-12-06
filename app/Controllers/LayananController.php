<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\ServiceIcon;
use App\Core\View;
use App\Models\Layanan;
use App\Models\LogAktivitas;

class LayananController {
    private const ALLOWED_UNITS = ['kg', 'pcs', 'pasang', 'm2'];
    private const ALLOWED_WORKFLOWS = ['wash_iron', 'wash_only', 'iron_only'];

    public function index(): void {
        Auth::requireRole(['Admin', 'Owner', 'Kasir']);

        // Admin melihat semua layanan agar dapat mengaktifkan kembali yang nonaktif
        $layanan = Auth::isAdmin() ? Layanan::all() : Layanan::getActive();
        $kategoriList = Layanan::getKategoriList();

        View::render('layanan/index', [
            'title'        => 'Tarif & Layanan - LaundryGo',
            'subtitle'     => 'Atur daftar layanan, harga per kg/satuan/m², dan metode pembayaran',
            'layanan'      => $layanan,
            'kategoriList' => $kategoriList,
            'isKasir'      => Auth::isKasir()
        ]);
    }

    private function resolveCategoryName(string $kategoriId): string {
        foreach (Layanan::getKategoriList() as $k) {
            if (($k['id_kategori'] ?? '') === $kategoriId) {
                return (string)($k['nama_kategori'] ?? '');
            }
        }
        return '';
    }

    public function store(): void {
        Auth::requireRole(['Admin']);

        $nama = trim(preg_replace('/\s+/', ' ', strip_tags((string)($_POST['nama_layanan'] ?? ''))));
        $harga = (int)round((float)($_POST['harga'] ?? 0));
        $estimasi = (int)($_POST['estimasi_waktu'] ?? 24);
        $satuanRaw = strtolower(trim((string)($_POST['satuan'] ?? 'kg')));
        $satuan = in_array($satuanRaw, self::ALLOWED_UNITS, true) ? $satuanRaw : 'kg';
        $kategori = Helper::sanitize($_POST['id_kategori'] ?? '');
        $status = isset($_POST['status_aktif']) ? 1 : 0;
        $requestedIcon = trim((string)($_POST['ikon'] ?? ''));
        $requestedAlur = strtolower(trim((string)($_POST['alur_pengerjaan'] ?? '')));

        if (mb_strlen($nama) < 2 || mb_strlen($nama) > 100 || $harga < 100 || $harga > 10000000 || $estimasi <= 0 || $estimasi > 720 || empty($kategori)) {
            Helper::setFlash('error', 'Semua kolom layanan wajib diisi dengan benar. Tarif minimal Rp 100 (bilangan bulat) dan estimasi waktu 1-720 jam.');
            Helper::redirect(Helper::url('layanan'));
        }

        // Cegah duplikasi layanan dengan nama sama (case-insensitive)
        if (Layanan::findByName($nama)) {
            Helper::setFlash('error', "Layanan '{$nama}' sudah terdaftar. Gunakan nama lain atau ubah tarif layanan yang sudah ada.");
            Helper::redirect(Helper::url('layanan'));
        }

        $katName = $this->resolveCategoryName($kategori);
        $iconKey = ServiceIcon::resolveKey($nama, $requestedIcon === 'auto' ? '' : $requestedIcon, $satuan, $katName);
        $alurMode = in_array($requestedAlur, self::ALLOWED_WORKFLOWS, true)
            ? $requestedAlur
            : ServiceIcon::workflow($nama, $katName, $satuan)['mode'];

        $id = Layanan::create([
            'nama_layanan'    => $nama,
            'harga'           => $harga,
            'estimasi_waktu'  => $estimasi,
            'satuan'          => $satuan,
            'status_aktif'    => $status,
            'id_kategori'     => $kategori,
            'ikon'            => $iconKey,
            'alur_pengerjaan' => $alurMode
        ]);

        LogAktivitas::log('Tambah Layanan', "Menambahkan layanan baru {$nama} ({$id}, Rp " . number_format($harga, 0, ',', '.') . "/{$satuan})", Auth::id());
        Helper::setFlash('success', "Layanan {$nama} berhasil ditambahkan!");
        Helper::redirect(Helper::url('layanan'));
    }

    public function update(): void {
        Auth::requireRole(['Admin']);

        $id = Helper::sanitize($_POST['id_layanan'] ?? '');
        $nama = trim(preg_replace('/\s+/', ' ', strip_tags((string)($_POST['nama_layanan'] ?? ''))));
        $harga = (int)round((float)($_POST['harga'] ?? 0));
        $estimasi = (int)($_POST['estimasi_waktu'] ?? 24);
        $satuanRaw = strtolower(trim((string)($_POST['satuan'] ?? 'kg')));
        $satuan = in_array($satuanRaw, self::ALLOWED_UNITS, true) ? $satuanRaw : 'kg';
        $kategori = Helper::sanitize($_POST['id_kategori'] ?? '');
        $status = isset($_POST['status_aktif']) ? 1 : 0;
        $requestedIcon = trim((string)($_POST['ikon'] ?? ''));
        $requestedAlur = strtolower(trim((string)($_POST['alur_pengerjaan'] ?? '')));

        if (empty($id) || mb_strlen($nama) < 2 || mb_strlen($nama) > 100 || $harga < 100 || $harga > 10000000 || $estimasi <= 0 || $estimasi > 720) {
            Helper::setFlash('error', 'Data layanan tidak valid. Pastikan tarif minimal Rp 100 (bilangan bulat) dan estimasi waktu 1-720 jam.');
            Helper::redirect(Helper::url('layanan'));
        }

        $existing = Layanan::findById($id);
        if (!$existing) {
            Helper::setFlash('error', 'Layanan tidak ditemukan.');
            Helper::redirect(Helper::url('layanan'));
        }

        // Cegah duplikasi nama dengan layanan lain
        if (Layanan::findByName($nama, $id)) {
            Helper::setFlash('error', "Nama layanan '{$nama}' sudah digunakan oleh layanan lain.");
            Helper::redirect(Helper::url('layanan'));
        }

        if (empty($kategori)) {
            $kategori = $existing['id_kategori'];
        }

        $katName = $this->resolveCategoryName($kategori);
        $iconInput = ($requestedIcon === 'auto') ? '' : ($requestedIcon !== '' ? $requestedIcon : ($existing['ikon'] ?? ''));
        $iconKey = ServiceIcon::resolveKey($nama, $iconInput, $satuan, $katName);
        $alurMode = in_array($requestedAlur, self::ALLOWED_WORKFLOWS, true)
            ? $requestedAlur
            : ServiceIcon::workflow($nama, $katName, $satuan, $existing['alur_pengerjaan'] ?? null)['mode'];

        Layanan::update($id, [
            'nama_layanan'    => $nama,
            'harga'           => $harga,
            'estimasi_waktu'  => $estimasi,
            'satuan'          => $satuan,
            'status_aktif'    => $status,
            'id_kategori'     => $kategori,
            'ikon'            => $iconKey,
            'alur_pengerjaan' => $alurMode
        ]);

        LogAktivitas::log('Edit Layanan', "Mengubah data layanan {$nama} ({$id})", Auth::id());
        Helper::setFlash('success', "Tarif & layanan {$nama} berhasil diperbarui!");
        Helper::redirect(Helper::url('layanan'));
    }

    public function delete(): void {
        Auth::requireRole(['Admin']);

        $id = Helper::sanitize($_POST['id_layanan'] ?? '');
        if ($id) {
            $item = Layanan::findById($id);
            if (!$item) {
                Helper::setFlash('error', 'Layanan tidak ditemukan.');
                Helper::redirect(Helper::url('layanan'));
            }

            $usedCount = Layanan::countUsage($id);
            if ($usedCount > 0) {
                Helper::setFlash('error', "Layanan '{$item['nama_layanan']}' sudah digunakan pada {$usedCount} riwayat transaksi sehingga tidak dapat dihapus permanen. Gunakan tombol Nonaktifkan agar arsip nota tetap aman.");
                Helper::redirect(Helper::url('layanan'));
            }

            try {
                Layanan::delete($id);
                LogAktivitas::log('Hapus Layanan', "Menghapus layanan {$item['nama_layanan']} ({$id})", Auth::id());
                Helper::setFlash('success', "Layanan {$item['nama_layanan']} berhasil dihapus permanen.");
            } catch (\PDOException $e) {
                Helper::setFlash('error', "Layanan tidak dapat dihapus permanen karena terhubung dengan data pesanan. Silakan nonaktifkan status layanan.");
            }
        }

        Helper::redirect(Helper::url('layanan'));
    }

    public function toggle(): void {
        Auth::requireRole(['Admin']);

        $id = Helper::sanitize($_POST['id_layanan'] ?? '');
        $item = Layanan::findById($id);

        if ($item) {
            $newStatus = ($item['status_aktif'] == 1) ? 0 : 1;
            $sql = "UPDATE layanan SET status_aktif = :st WHERE id_layanan = :id";
            \App\Core\Database::execute($sql, ['st' => $newStatus, 'id' => $id]);
            $label = $newStatus == 1 ? 'diaktifkan kembali' : 'dinonaktifkan';
            LogAktivitas::log('Toggle Layanan', "Layanan {$item['nama_layanan']} ({$id}) {$label}", Auth::id());
            Helper::setFlash('success', "Layanan {$item['nama_layanan']} berhasil {$label}!");
        } else {
            Helper::setFlash('error', "Layanan tidak ditemukan.");
        }

        Helper::redirect(Helper::url('layanan'));
    }
}
