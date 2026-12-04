-- ========================================================
-- INDEKS OPTIMASI PERFORMA QUERY LAUNDRYGO
-- ========================================================
-- Menambahkan indeks komposit dan indeks tanggal/status untuk
-- mempercepat query dashboard, laporan keuangan, dan pencarian.

-- 1. Tabel Pesanan
ALTER TABLE `pesanan` ADD INDEX `idx_pesanan_tanggal_masuk` (`tanggal_masuk`);
ALTER TABLE `pesanan` ADD INDEX `idx_pesanan_tanggal_keluar` (`tanggal_keluar`);
ALTER TABLE `pesanan` ADD INDEX `idx_pesanan_status_cucian` (`status_cucian`);
ALTER TABLE `pesanan` ADD INDEX `idx_pesanan_status_bayar` (`status_pembayaran`);
ALTER TABLE `pesanan` ADD INDEX `idx_pesanan_produksi` (`status_cucian`, `is_kilat`, `tanggal_keluar`);

-- 2. Tabel Pembayaran
ALTER TABLE `pembayaran` ADD INDEX `idx_pembayaran_tanggal` (`tanggal_pembayaran`);

-- 3. Tabel Pengeluaran
ALTER TABLE `pengeluaran` ADD INDEX `idx_pengeluaran_tanggal` (`tanggal_pengeluaran`);

-- 4. Tabel Log Aktivitas
ALTER TABLE `log_aktivitas` ADD INDEX `idx_log_waktu` (`waktu_aktivitas`);

-- 5. Tabel Riwayat Status
ALTER TABLE `riwayat_status` ADD INDEX `idx_riwayat_waktu` (`waktu_status`);
