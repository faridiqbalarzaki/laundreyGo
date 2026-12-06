-- ========================================================
-- INDEKS OPTIMASI PERFORMA QUERY LAUNDRYGO (POSTGRESQL)
-- ========================================================
-- Menambahkan indeks komposit dan indeks tanggal/status untuk
-- mempercepat query dashboard, laporan keuangan, dan pencarian.

-- 1. Tabel Pesanan
CREATE INDEX IF NOT EXISTS idx_pesanan_tanggal_masuk ON pesanan (tanggal_masuk);
CREATE INDEX IF NOT EXISTS idx_pesanan_tanggal_keluar ON pesanan (tanggal_keluar);
CREATE INDEX IF NOT EXISTS idx_pesanan_status_cucian ON pesanan (status_cucian);
CREATE INDEX IF NOT EXISTS idx_pesanan_status_bayar ON pesanan (status_pembayaran);
CREATE INDEX IF NOT EXISTS idx_pesanan_produksi ON pesanan (status_cucian, is_kilat, tanggal_keluar);

-- 2. Tabel Pembayaran
CREATE INDEX IF NOT EXISTS idx_pembayaran_tanggal ON pembayaran (tanggal_pembayaran);

-- 3. Tabel Pengeluaran
CREATE INDEX IF NOT EXISTS idx_pengeluaran_tanggal ON pengeluaran (tanggal_pengeluaran);

-- 4. Tabel Log Aktivitas
CREATE INDEX IF NOT EXISTS idx_log_waktu ON log_aktivitas (waktu_aktivitas);

-- 5. Tabel Riwayat Status
CREATE INDEX IF NOT EXISTS idx_riwayat_waktu ON riwayat_status (waktu_status);
