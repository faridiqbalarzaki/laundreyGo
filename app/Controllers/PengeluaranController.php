<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Helper;
use App\Core\View;
use App\Models\Pengeluaran;
use App\Models\LogAktivitas;

class PengeluaranController {
    public function index(): void {
        Auth::requireRole(['Admin']);

        $kategori = $_GET['kategori'] ?? 'Semua';
        $bulan = $_GET['bulan'] ?? 'semua';
        $bulanFilter = ($bulan === 'semua' || $bulan === '') ? null : $bulan;

        $pengeluaran = Pengeluaran::all($kategori, $bulanFilter);
        $allPengeluaran = ($kategori === 'Semua') ? $pengeluaran : Pengeluaran::all('Semua', $bulanFilter);
        $kategoriList = Pengeluaran::getKategoriList();

        $totalPengeluaran = array_reduce($pengeluaran, function($carry, $item) {
            return $carry + (float)$item['jumlah'];
        }, 0);

        View::render('pengeluaran/index', [
            'title'            => 'Pengeluaran Operasional',
            'subtitle'         => 'Catatan belanja deterjen, plastik, token listrik, dan rekap beban usaha harian',
            'pengeluaran'      => $pengeluaran,
            'allPengeluaran'   => $allPengeluaran,
            'kategoriList'     => $kategoriList,
            'activeKategori'   => $kategori,
            'activeBulan'      => $bulan,
            'totalPengeluaran' => $totalPengeluaran
        ]);
    }

    /**
     * Normalisasi input tanggal dari <input type="date"> maupun <input type="datetime-local">
     * ke format timestamp PostgreSQL YYYY-MM-DD HH:MM:SS agar tanggal pilihan admin tersimpan akurat.
     */
    private function normalizeTanggalPengeluaran(string $raw): string {
        $raw = trim($raw);
        if (preg_match('/^(\d{4}-\d{2}-\d{2})[T ](\d{2}:\d{2})(?::(\d{2}))?$/', $raw, $m)) {
            $sec = $m[3] ?? '00';
            return "{$m[1]} {$m[2]}:{$sec}";
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return $raw . ' ' . date('H:i:s');
        }
        return date('Y-m-d H:i:s');
    }

    public function store(): void {
        Auth::requireRole(['Admin']);

        $tgl = $this->normalizeTanggalPengeluaran((string)($_POST['tanggal_pengeluaran'] ?? ''));
        $kategori = Helper::sanitize($_POST['id_kategori_pengeluaran'] ?? '');
        $keterangan = trim(strip_tags($_POST['keterangan'] ?? ''));
        $jumlah = (float)($_POST['jumlah'] ?? 0);

        if (empty($kategori) || mb_strlen($keterangan) < 3 || $jumlah <= 0 || $jumlah > 1000000000) {
            Helper::setFlash('error', 'Semua kolom pengeluaran wajib diisi dengan benar. Nominal harus lebih dari 0 dan keterangan minimal 3 karakter.');
            Helper::redirect(Helper::url('pengeluaran'));
        }

        $id = Pengeluaran::create([
            'tanggal_pengeluaran'    => $tgl,
            'id_kategori_pengeluaran'=> $kategori,
            'keterangan'             => $keterangan,
            'jumlah'                 => $jumlah,
            'id_anggota'             => Auth::id()
        ]);

        LogAktivitas::log('Catat Pengeluaran', "Pengeluaran {$id} sebesar Rp " . number_format($jumlah, 0, ',', '.') . " untuk {$keterangan}", Auth::id());
        Helper::setFlash('success', 'Pengeluaran baru berhasil dicatat!');
        Helper::redirect(Helper::url('pengeluaran'));
    }

    public function update(): void {
        Auth::requireRole(['Admin']);

        $id = Helper::sanitize($_POST['id_pengeluaran'] ?? '');
        $tgl = $this->normalizeTanggalPengeluaran((string)($_POST['tanggal_pengeluaran'] ?? ''));
        $kategori = Helper::sanitize($_POST['id_kategori_pengeluaran'] ?? '');
        $keterangan = trim(strip_tags($_POST['keterangan'] ?? ''));
        $jumlah = (float)($_POST['jumlah'] ?? 0);

        if (empty($id) || empty($kategori) || mb_strlen($keterangan) < 3 || $jumlah <= 0 || $jumlah > 1000000000) {
            Helper::setFlash('error', 'Semua kolom pengeluaran wajib diisi dengan benar. Nominal harus lebih dari 0.');
            Helper::redirect(Helper::url('pengeluaran'));
        }

        Pengeluaran::update($id, [
            'tanggal_pengeluaran'    => $tgl,
            'id_kategori_pengeluaran'=> $kategori,
            'keterangan'             => $keterangan,
            'jumlah'                 => $jumlah
        ]);

        LogAktivitas::log('Ubah Pengeluaran', "Memperbarui pengeluaran {$id} ({$keterangan})", Auth::id());
        Helper::setFlash('success', 'Catatan pengeluaran berhasil diperbarui!');
        Helper::redirect(Helper::url('pengeluaran'));
    }

    public function delete(): void {
        Auth::requireRole(['Admin']);

        $id = Helper::sanitize($_POST['id_pengeluaran'] ?? '');
        if ($id) {
            Pengeluaran::delete($id);
            LogAktivitas::log('Hapus Pengeluaran', "Menghapus pengeluaran {$id}", Auth::id());
            Helper::setFlash('success', "Catatan pengeluaran {$id} berhasil dihapus.");
        }

        Helper::redirect(Helper::url('pengeluaran'));
    }
}
