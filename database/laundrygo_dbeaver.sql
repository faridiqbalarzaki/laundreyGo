-- ============================================================
-- LaundryGo Aqua - PostgreSQL Schema & Seed Data for DBeaver
-- ============================================================

--
-- PostgreSQL database dump
--

-- Dumped from database version 17.0
-- Dumped by pg_dump version 17.0

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: anggota; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.anggota (
    id_anggota character varying(10) NOT NULL,
    username character varying(50) NOT NULL,
    password character varying(255) NOT NULL,
    nama_anggota character varying(100) NOT NULL,
    status_aktif smallint DEFAULT 1,
    id_role character varying(10) NOT NULL
);


--
-- Name: detail_pesanan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.detail_pesanan (
    id_detail character varying(20) NOT NULL,
    jumlah numeric(10,2) NOT NULL,
    harga_satuan numeric(12,2) NOT NULL,
    id_pesanan character varying(20) NOT NULL,
    id_layanan character varying(10) NOT NULL,
    status_item character varying(30) DEFAULT 'Antrean'::character varying
);


--
-- Name: kategori_layanan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.kategori_layanan (
    id_kategori character varying(10) NOT NULL,
    nama_kategori character varying(50) NOT NULL,
    deskripsi character varying(255),
    status_aktif smallint DEFAULT 1
);


--
-- Name: kategori_pengeluaran; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.kategori_pengeluaran (
    id_kategori_pengeluaran character varying(10) NOT NULL,
    nama_kategori character varying(50) NOT NULL,
    deskripsi character varying(255)
);


--
-- Name: layanan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.layanan (
    id_layanan character varying(10) NOT NULL,
    nama_layanan character varying(100) NOT NULL,
    harga numeric(12,2) NOT NULL,
    estimasi_waktu smallint DEFAULT 24,
    satuan character varying(20) DEFAULT 'kg'::character varying,
    status_aktif smallint DEFAULT 1,
    id_kategori character varying(10) NOT NULL
);


--
-- Name: log_aktivitas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.log_aktivitas (
    id_log character varying(20) NOT NULL,
    aktivitas character varying(100) NOT NULL,
    waktu_aktivitas timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    keterangan character varying(255),
    id_anggota character varying(10)
);


--
-- Name: metode_pembayaran; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.metode_pembayaran (
    id_metode character varying(10) NOT NULL,
    nama_metode character varying(100) NOT NULL
);


--
-- Name: pelanggan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pelanggan (
    id_pelanggan character varying(10) NOT NULL,
    nama_pelanggan character varying(100) NOT NULL,
    no_telepon character varying(20) NOT NULL
);


--
-- Name: pembayaran; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pembayaran (
    id_pembayaran character varying(20) NOT NULL,
    tanggal_pembayaran timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    jumlah_bayar numeric(12,2) NOT NULL,
    uang_kembalian numeric(12,2) DEFAULT 0,
    id_pesanan character varying(20) NOT NULL,
    id_metode character varying(10) NOT NULL,
    id_anggota character varying(10)
);


--
-- Name: pengeluaran; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pengeluaran (
    id_pengeluaran character varying(20) NOT NULL,
    tanggal_pengeluaran timestamp without time zone DEFAULT CURRENT_DATE,
    keterangan character varying(255) NOT NULL,
    jumlah numeric(12,2) NOT NULL,
    id_anggota character varying(10),
    id_kategori_pengeluaran character varying(10) NOT NULL
);


--
-- Name: pesanan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pesanan (
    id_pesanan character varying(20) NOT NULL,
    tanggal_masuk timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    tanggal_keluar timestamp without time zone,
    status_cucian character varying(30) DEFAULT 'Antrean'::character varying,
    total_harga numeric(12,2) DEFAULT 0,
    status_pembayaran character varying(20) DEFAULT 'Belum Lunas'::character varying,
    lokasi_rak character varying(20),
    catatan_khusus text,
    is_kilat boolean DEFAULT false,
    id_pelanggan character varying(10) NOT NULL,
    id_anggota character varying(10)
);


--
-- Name: riwayat_status; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.riwayat_status (
    id_riwayat character varying(20) NOT NULL,
    status character varying(30) NOT NULL,
    waktu_status timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    keterangan character varying(255),
    id_pesanan character varying(20) NOT NULL,
    id_anggota character varying(10)
);


--
-- Name: role; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.role (
    id_role character varying(10) NOT NULL,
    nama_role character varying(50) NOT NULL
);


--
-- Data for Name: anggota; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.anggota VALUES ('USR-001', 'admin', '$2y$10$NAxHCSiGwoZG848Y741S0eP2Z23IYrNjz7ii8xSh.Eqma1CrisA2K', 'Administrator Utama', 1, 'ADM');
INSERT INTO public.anggota VALUES ('USR-002', 'kasir', '$2y$10$HKrwZcDARsw2JJwmh4yMgeRFL.Z0ECrOwIjvsiszZgNFYW.go76Ri', 'Kasir Outlet', 1, 'KAS');
INSERT INTO public.anggota VALUES ('USR-003', 'petugas', '$2y$10$HKrwZcDARsw2JJwmh4yMgeRFL.Z0ECrOwIjvsiszZgNFYW.go76Ri', 'Petugas Produksi', 1, 'PET');


--
-- Data for Name: detail_pesanan; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.detail_pesanan VALUES ('DET-001', 4.00, 7000.00, 'LG-261114-001', 'LAY-01', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-002', 5.00, 7000.00, 'LG-261114-002', 'LAY-01', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-003', 3.00, 12000.00, 'LG-261115-001', 'LAY-06', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-004', 3.00, 7000.00, 'LG-261115-002', 'LAY-01', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-005', 2.00, 12000.00, 'LG-261116-001', 'LAY-06', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-006', 5.00, 10000.00, 'LG-261117-001', 'LAY-06', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-007', 5.00, 25000.00, 'LG-261118-001', 'LAY-04', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-008', 2.00, 6500.00, 'LG-261118-001', 'LAY-01', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-011', 1.00, 6500.00, 'LG-261201-001', 'LAY-01', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-012', 2.00, 6500.00, 'LG-261201-002', 'LAY-01', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-013', 1.00, 6500.00, 'LG-261201-003', 'LAY-01', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-014', 7.00, 5000.00, 'LG-261201-004', 'LAY-02', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-015', 8.00, 10000.00, 'LG-261201-004', 'LAY-06', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-016', 1.00, 15000.00, 'LG-261202-001', 'LAY-07', 'Siap Diambil');
INSERT INTO public.detail_pesanan VALUES ('DET-017', 1.00, 15000.00, 'LG-261202-002', 'LAY-07', 'Siap Diambil');
INSERT INTO public.detail_pesanan VALUES ('DET-018', 1.00, 25000.00, 'LG-261202-002', 'LAY-04', 'Siap Diambil');
INSERT INTO public.detail_pesanan VALUES ('DET-019', 2.00, 15000.00, 'LG-261202-003', 'LAY-07', 'Siap Diambil');
INSERT INTO public.detail_pesanan VALUES ('DET-020', 1.00, 25000.00, 'LG-261202-003', 'LAY-04', 'Siap Diambil');
INSERT INTO public.detail_pesanan VALUES ('DET-021', 2.00, 6500.00, 'LG-261202-004', 'LAY-01', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-022', 8.00, 4500.00, 'LG-261202-004', 'LAY-03', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-023', 1.00, 15000.00, 'LG-261203-001', 'LAY-07', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-024', 1.00, 25000.00, 'LG-261203-001', 'LAY-04', 'Selesai');
INSERT INTO public.detail_pesanan VALUES ('DET-025', 1.00, 5000.00, 'LG-261203-002', 'LAY-02', 'Antrean');
INSERT INTO public.detail_pesanan VALUES ('DET-026', 2.00, 6500.00, 'LG-261203-002', 'LAY-01', 'Antrean');
INSERT INTO public.detail_pesanan VALUES ('DET-027', 1.00, 15000.00, 'LG-261203-002', 'LAY-07', 'Antrean');
INSERT INTO public.detail_pesanan VALUES ('DET-028', 1.00, 25000.00, 'LG-261203-002', 'LAY-04', 'Antrean');


--
-- Data for Name: kategori_layanan; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.kategori_layanan VALUES ('KAT-01', 'Kiloan', 'Layanan cuci berbasis timbangan per kilogram', 1);
INSERT INTO public.kategori_layanan VALUES ('KAT-02', 'Satuan', 'Layanan khusus per potong (jas, bed cover, sepatu, dll)', 1);
INSERT INTO public.kategori_layanan VALUES ('KAT-03', 'Express', 'Layanan kilat prioritas tinggi SLA < 12 jam', 1);


--
-- Data for Name: kategori_pengeluaran; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.kategori_pengeluaran VALUES ('KP-01', 'Operasional & Listrik', 'Biaya listrik, air PDAM, dan utilitas ruko');
INSERT INTO public.kategori_pengeluaran VALUES ('KP-02', 'Bahan Baku & Sabun', 'Detergen konsentrat, parfum laundry, softener, plastik packing');
INSERT INTO public.kategori_pengeluaran VALUES ('KP-03', 'Gaji & Upah', 'Gaji karyawan dan uang makan');
INSERT INTO public.kategori_pengeluaran VALUES ('KP-04', 'Pemeliharaan', 'Service mesin cuci, setrika uap, dan dryer');


--
-- Data for Name: layanan; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.layanan VALUES ('LAY-01', 'Cuci Kering + Setrika', 6500.00, 24, 'kg', 1, 'KAT-01');
INSERT INTO public.layanan VALUES ('LAY-02', 'Cuci Kering Saja', 5000.00, 24, 'kg', 1, 'KAT-01');
INSERT INTO public.layanan VALUES ('LAY-03', 'Setrika Saja', 4500.00, 24, 'kg', 1, 'KAT-01');
INSERT INTO public.layanan VALUES ('LAY-04', 'Bed Cover', 25000.00, 24, 'pcs', 1, 'KAT-02');
INSERT INTO public.layanan VALUES ('LAY-07', 'Selimut', 15000.00, 24, 'pcs', 1, 'KAT-02');
INSERT INTO public.layanan VALUES ('LAY-06', 'Kilat', 10000.00, 6, 'kg', 1, 'KAT-03');


--
-- Data for Name: log_aktivitas; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.log_aktivitas VALUES ('LOG-0001', 'Login', '2026-11-16 20:29:45', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0002', 'Login', '2026-11-16 20:56:11', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0003', 'Tambah Pelanggan', '2026-11-16 20:56:56', 'Menambahkan pelanggan baru Farid iqbal (PEL-006)', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0004', 'Transaksi POS', '2026-11-16 20:57:32', 'Membuat pesanan baru LG-261116-001 untuk pelanggan PEL-006', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0005', 'Logout', '2026-11-16 20:57:48', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0006', 'Login', '2026-11-16 20:58:00', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0007', 'Lantai Produksi', '2026-11-16 20:58:10', 'Pesanan LG-261116-001 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0008', 'Lantai Produksi', '2026-11-16 20:58:36', 'Pesanan LG-261115-002 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0009', 'Lantai Produksi', '2026-11-16 20:58:43', 'Pesanan LG-261116-001 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0010', 'Login', '2026-11-16 21:09:48', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0011', 'Lantai Produksi', '2026-11-16 21:12:13', 'Pesanan LG-261115-001 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0012', 'Lantai Produksi', '2026-11-16 21:12:20', 'Pesanan LG-261115-002 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0013', 'Lantai Produksi', '2026-11-16 21:12:27', 'Pesanan LG-261115-002 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0014', 'Logout', '2026-11-16 21:12:43', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0015', 'Login', '2026-11-16 21:16:43', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0016', 'Logout', '2026-11-16 21:16:43', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0017', 'Login', '2026-11-16 21:18:45', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0018', 'Logout', '2026-11-16 21:19:28', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0019', 'Login', '2026-11-16 21:31:58', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0020', 'Login', '2026-11-16 21:37:59', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0021', 'Logout', '2026-11-16 21:38:42', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0022', 'Login', '2026-11-16 21:42:19', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0023', 'Login', '2026-11-16 21:46:05', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0024', 'Logout', '2026-11-16 22:04:13', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0025', 'Login', '2026-11-16 22:11:11', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0026', 'Login', '2026-11-16 22:18:58', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0027', 'Login', '2026-11-16 22:19:05', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0028', 'Logout', '2026-11-16 22:20:19', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0029', 'Login', '2026-11-16 22:20:26', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0030', 'Logout', '2026-11-16 22:20:59', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0031', 'Login', '2026-11-16 22:21:04', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0032', 'Logout', '2026-11-16 22:21:16', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0033', 'Login', '2026-11-16 22:21:21', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0034', 'Logout', '2026-11-16 22:40:50', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0035', 'Login', '2026-11-16 22:41:00', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0036', 'Logout', '2026-11-16 22:42:31', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0037', 'Login', '2026-11-16 22:42:38', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0038', 'Logout', '2026-11-16 22:43:15', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0039', 'Login', '2026-11-16 22:43:20', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0040', 'Logout', '2026-11-16 22:46:13', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0041', 'Login', '2026-11-16 22:46:30', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0042', 'Catat Pengeluaran', '2026-11-16 22:55:11', 'Pengeluaran EXP-001 sebesar Rp 200.000 untuk Sabun', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0043', 'Logout', '2026-11-16 23:05:34', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0044', 'Login', '2026-11-16 23:05:47', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0045', 'Logout', '2026-11-16 23:21:54', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0046', 'Login', '2026-11-16 23:22:03', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0047', 'Logout', '2026-11-16 23:22:57', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0048', 'Login', '2026-11-16 23:23:08', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0049', 'Login', '2026-11-17 10:03:35', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0050', 'Logout', '2026-11-17 10:04:19', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0051', 'Login', '2026-11-17 10:04:49', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0052', 'Logout', '2026-11-17 10:05:04', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0053', 'Login', '2026-11-17 10:05:55', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0054', 'Lantai Produksi', '2026-11-17 10:06:18', 'Pesanan LG-261114-002 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0055', 'Logout', '2026-11-17 10:07:07', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0056', 'Login', '2026-11-17 10:07:16', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0057', 'Logout', '2026-11-17 10:19:36', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0058', 'Login', '2026-11-17 10:19:44', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0059', 'Transaksi POS', '2026-11-17 10:23:48', 'Membuat pesanan baru LG-261117-001 untuk pelanggan PEL-007', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0060', 'Transaksi POS', '2026-11-17 10:48:47', 'Membuat pesanan baru LG-261117-001 untuk pelanggan PEL-007', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0061', 'Pengambilan Pesanan', '2026-11-17 11:05:28', 'Pesanan LG-261115-002 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0062', 'Pengambilan Pesanan', '2026-11-17 11:47:29', 'Pesanan LG-TEST-METODE diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0063', 'Login', '2026-11-17 22:53:24', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0064', 'Pengambilan Pesanan', '2026-11-17 22:53:44', 'Pesanan LG-261116-001 diambil oleh pelanggan', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0065', 'Logout', '2026-11-17 22:54:09', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0066', 'Login', '2026-11-17 22:54:17', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0067', 'Tambah Pelanggan', '2026-11-17 23:09:05', 'Menambahkan pelanggan baru Iqbal Test (PEL-007) dari POS', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0068', 'Transaksi POS', '2026-11-17 23:09:06', 'Membuat pesanan baru LG-261117-001 untuk pelanggan PEL-007', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0069', 'Tambah Pelanggan', '2026-11-17 23:10:38', 'Menambahkan pelanggan baru Iqbal (PEL-007) dari POS', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0070', 'Transaksi POS', '2026-11-17 23:11:08', 'Membuat pesanan baru LG-261117-001 untuk pelanggan PEL-007', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0071', 'Logout', '2026-11-17 23:11:41', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0072', 'Login', '2026-11-17 23:11:47', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0073', 'Lantai Produksi', '2026-11-17 23:11:51', 'Pesanan LG-261117-001 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0074', 'Lantai Produksi', '2026-11-17 23:12:29', 'Pesanan LG-261117-001 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0075', 'Logout', '2026-11-17 23:12:36', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0076', 'Login', '2026-11-17 23:12:42', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0077', 'Pengambilan Pesanan', '2026-11-17 23:13:08', 'Pesanan LG-261117-001 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0078', 'Logout', '2026-11-17 23:29:44', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0079', 'Login', '2026-11-17 23:29:53', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0080', 'Login', '2026-11-18 07:29:08', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0081', 'Tambah Pelanggan', '2026-11-18 07:31:17', 'Menambahkan pelanggan baru Arya (PEL-008) dari POS', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0082', 'Transaksi POS', '2026-11-18 07:32:22', 'Membuat pesanan baru LG-261118-001 untuk pelanggan PEL-008', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0083', 'Logout', '2026-11-18 07:32:28', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0084', 'Login', '2026-11-18 07:32:37', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0085', 'Lantai Produksi', '2026-11-18 07:32:42', 'Pesanan LG-261118-001 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0086', 'Lantai Produksi', '2026-11-18 07:34:18', 'Pesanan LG-261118-001 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0087', 'Logout', '2026-11-18 07:34:26', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0088', 'Login', '2026-11-18 07:34:33', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0089', 'Logout', '2026-11-18 07:34:42', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0090', 'Login', '2026-11-18 07:35:02', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0091', 'Pengambilan Pesanan', '2026-11-18 07:35:09', 'Pesanan LG-261118-001 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0092', 'Edit Pelanggan', '2026-11-18 07:35:51', 'Mengubah data pelanggan PEL-008', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0093', 'Logout', '2026-11-18 07:48:27', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0094', 'Login', '2026-11-18 07:48:40', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0095', 'Hapus Pelanggan', '2026-11-18 07:48:49', 'Menghapus pelanggan PEL-005', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0096', 'Logout', '2026-11-18 07:49:08', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0097', 'Login', '2026-11-18 07:50:11', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0098', 'PG Test', '2026-11-20 21:04:08.873821', 'Test PostgreSQL integration', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0099', 'Login', '2026-11-21 00:11:48.269669', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0100', 'Logout', '2026-11-21 00:24:05.701315', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0101', 'Login', '2026-11-21 00:24:27.807291', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0102', 'Logout', '2026-11-21 00:24:35.732279', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0103', 'Login', '2026-11-21 00:25:36.208513', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0104', 'Logout', '2026-11-21 00:27:35.486567', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0105', 'Login', '2026-11-21 00:27:43.165051', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0106', 'Logout', '2026-11-21 00:28:13.398527', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0107', 'Login', '2026-11-21 00:28:19.774037', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0108', 'Logout', '2026-11-21 00:29:34.460618', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0109', 'Login', '2026-11-21 00:29:37.132971', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0110', 'Logout', '2026-11-21 00:30:13.356843', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0111', 'Login', '2026-11-21 00:30:17.271688', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0112', 'Logout', '2026-11-21 00:33:38.672899', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0113', 'Login', '2026-11-21 00:33:46.586886', 'User login ke sistem dari IP ::1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0114', 'Login', '2026-12-01 06:16:55.755', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0115', 'Tambah Pelanggan', '2026-12-01 07:00:46.678053', 'Menambahkan pelanggan baru Alya (PEL-009) dari POS', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0116', 'Transaksi POS', '2026-12-01 07:02:05.025769', 'Membuat pesanan baru 001 untuk pelanggan PEL-009', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0117', 'Logout', '2026-12-01 07:02:16.176765', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0118', 'Login', '2026-12-01 07:02:26.865222', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0119', 'Lantai Produksi', '2026-12-01 07:02:50.157046', 'Pesanan 001 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0120', 'Lantai Produksi', '2026-12-01 07:02:57.720353', 'Pesanan 001 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0121', 'Lantai Produksi', '2026-12-01 07:03:08.784155', 'Pesanan 001 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0122', 'Lantai Produksi', '2026-12-01 07:03:16.217539', 'Pesanan LG-261114-002 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0123', 'Logout', '2026-12-01 07:03:23.503294', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0124', 'Login', '2026-12-01 07:03:33.69221', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0125', 'Logout', '2026-12-01 07:03:53.341615', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0126', 'Login', '2026-12-01 07:14:18.832877', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0127', 'Logout', '2026-12-01 07:15:14.103032', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0128', 'Login', '2026-12-01 07:20:27.087614', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0129', 'Transaksi POS', '2026-12-01 07:22:57.67859', 'Membuat pesanan baru LG-261201-001 untuk pelanggan PEL-006', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0130', 'Transaksi POS', '2026-12-01 07:23:32.811752', 'Membuat pesanan baru LG-261201-002 untuk pelanggan PEL-008', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0131', 'Logout', '2026-12-01 07:23:42.49385', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0132', 'Login', '2026-12-01 07:33:07.208105', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0133', 'Login', '2026-12-01 07:34:46.239692', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0134', 'Transaksi POS', '2026-12-01 07:46:06.471759', 'Membuat pesanan baru LG-261201-003 untuk pelanggan PEL-008', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0135', 'Login', '2026-12-01 07:51:29.142039', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0136', 'Login', '2026-12-01 07:53:42.40038', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0137', 'Logout', '2026-12-01 08:03:05.662305', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0138', 'Login', '2026-12-01 08:03:12.87052', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0139', 'Catat Pengeluaran', '2026-12-01 08:05:08.265869', 'Pengeluaran EXP-002 sebesar Rp 200.000 untuk Listrik bulan Desember', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0140', 'Login', '2026-12-01 08:05:46.96115', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0141', 'Login', '2026-12-01 08:08:08.924522', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0142', 'Login', '2026-12-01 08:08:10.686428', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0143', 'Login', '2026-12-01 08:08:35.410985', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0144', 'Login', '2026-12-01 08:10:49.652431', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0145', 'Login', '2026-12-01 08:16:37.345047', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0146', 'Login', '2026-12-01 08:21:03.373101', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0147', 'Login', '2026-12-01 08:23:01.858994', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0148', 'Login', '2026-12-01 08:25:01.092597', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0149', 'Login', '2026-12-01 08:27:59.223944', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0150', 'Login', '2026-12-01 08:31:17.135022', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0151', 'Logout', '2026-12-01 08:32:47.655414', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0152', 'Login', '2026-12-01 08:32:56.171501', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0153', 'Login', '2026-12-01 09:59:02.603245', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0154', 'Transaksi POS', '2026-12-01 09:59:58.727662', 'Membuat pesanan baru LG-261201-004 untuk pelanggan PEL-004', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0155', 'Logout', '2026-12-01 10:00:14.17399', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0156', 'Login', '2026-12-01 10:00:25.411095', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0157', 'Lantai Produksi', '2026-12-01 10:00:36.518802', 'Pesanan LG-261201-004 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0158', 'Lantai Produksi', '2026-12-01 10:00:49.418648', 'Pesanan LG-261201-004 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0159', 'Logout', '2026-12-01 10:00:55.632502', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0160', 'Login', '2026-12-01 10:02:16.256042', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0161', 'Logout', '2026-12-01 10:03:02.678596', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0162', 'Login', '2026-12-01 10:03:26.0564', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0163', 'Login', '2026-12-01 10:07:05.117954', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0164', 'Logout', '2026-12-01 10:07:59.375257', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0165', 'Login', '2026-12-01 11:36:17.486571', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0166', 'Transaksi POS', '2026-12-01 11:37:16.666516', 'Membuat pesanan baru LG-261201-005 untuk pelanggan PEL-006', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0167', 'Logout', '2026-12-01 11:37:42.316298', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0168', 'Login', '2026-12-01 11:37:48.306342', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0169', 'Lantai Produksi', '2026-12-01 11:38:04.250531', 'Pesanan LG-261201-001 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0170', 'Lantai Produksi', '2026-12-01 11:38:15.76258', 'Pesanan LG-261201-001 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0171', 'Lantai Produksi', '2026-12-01 11:38:30.345974', 'Pesanan LG-261201-001 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0172', 'Logout', '2026-12-01 11:38:48.176687', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0173', 'Login', '2026-12-01 11:38:55.514125', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0174', 'Pengambilan Pesanan', '2026-12-01 11:39:52.278508', 'Pesanan LG-261114-002 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0175', 'Logout', '2026-12-01 11:40:58.652153', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0176', 'Login', '2026-12-01 11:41:04.33953', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0177', 'Logout', '2026-12-01 11:42:26.400223', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0178', 'Login', '2026-12-02 12:52:02.988227', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0179', 'Pengambilan Pesanan', '2026-12-02 12:55:34.061424', 'Pesanan LG-261201-001 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0180', 'Logout', '2026-12-02 12:57:01.375296', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0181', 'Login', '2026-12-02 12:57:12.649396', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0182', 'Lantai Produksi', '2026-12-02 12:57:21.077065', 'Pesanan LG-261201-002 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0183', 'Lantai Produksi', '2026-12-02 12:57:22.081879', 'Pesanan LG-261201-002 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0184', 'Lantai Produksi', '2026-12-02 12:57:25.26776', 'Pesanan LG-261201-002 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0185', 'Lantai Produksi', '2026-12-02 12:57:26.602692', 'Pesanan LG-261201-003 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0186', 'Lantai Produksi', '2026-12-02 12:57:27.270485', 'Pesanan LG-261201-003 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0187', 'Lantai Produksi', '2026-12-02 12:57:29.361164', 'Pesanan LG-261201-003 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0188', 'Login', '2026-12-02 12:58:28.30221', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0189', 'Logout', '2026-12-02 13:13:50.278968', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0190', 'Login', '2026-12-02 13:20:42.610156', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0191', 'Transaksi POS', '2026-12-02 13:21:24.031468', 'Membuat pesanan baru LG-261202-001 untuk pelanggan PEL-006', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0192', 'Logout', '2026-12-02 13:21:31.427181', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0193', 'Login', '2026-12-02 13:21:37.624919', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0194', 'Logout', '2026-12-02 13:21:42.416701', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0195', 'Login', '2026-12-02 13:21:49.127141', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0196', 'Lantai Produksi', '2026-12-02 13:21:58.059409', 'Pesanan LG-261202-001 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0197', 'Logout', '2026-12-02 13:25:57.020471', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0198', 'Login', '2026-12-02 13:44:54.350391', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0199', 'Pengambilan Pesanan', '2026-12-02 13:46:53.91244', 'Pesanan LG-261201-003 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0200', 'Pengambilan Pesanan', '2026-12-02 13:46:58.022209', 'Pesanan LG-261201-002 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0201', 'Pengambilan Pesanan', '2026-12-02 13:47:01.924365', 'Pesanan LG-261201-004 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0202', 'Pengambilan Pesanan', '2026-12-02 13:47:07.073373', 'Pesanan LG-261115-001 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0203', 'Pengambilan Pesanan', '2026-12-02 13:47:12.008318', 'Pesanan LG-261114-001 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0204', 'Logout', '2026-12-02 13:48:51.155173', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0205', 'Login', '2026-12-02 13:49:02.489153', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0206', 'Toggle Layanan', '2026-12-02 13:49:34.542787', 'Layanan Kilat (LAY-06) dinonaktifkan', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0207', 'Logout', '2026-12-02 13:49:40.245386', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0208', 'Login', '2026-12-02 13:49:47.289609', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0209', 'Logout', '2026-12-02 13:49:55.538499', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0210', 'Login', '2026-12-02 13:50:02.098633', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0211', 'Toggle Layanan', '2026-12-02 13:50:14.282463', 'Layanan Kilat (LAY-06) diaktifkan kembali', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0212', 'Logout', '2026-12-02 13:55:27.193123', 'User keluar dari sistem', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0213', 'Login', '2026-12-02 14:15:54.080431', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0214', 'Transaksi POS', '2026-12-02 14:17:03.898978', 'Membuat pesanan baru LG-261202-002 untuk pelanggan PEL-006', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0215', 'Logout', '2026-12-02 14:17:08.732073', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0216', 'Login', '2026-12-02 14:17:17.238795', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0217', 'Lantai Produksi', '2026-12-02 14:17:53.592781', 'Pesanan LG-261202-001 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0218', 'Lantai Produksi', '2026-12-02 14:17:57.095632', 'Pesanan LG-261202-002 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0219', 'Logout', '2026-12-02 14:18:04.023614', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0220', 'Login', '2026-12-02 14:18:14.941996', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0221', 'Transaksi POS', '2026-12-02 14:18:35.212858', 'Membuat pesanan baru LG-261202-003 untuk pelanggan PEL-008', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0222', 'Logout', '2026-12-02 14:18:46.386956', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0223', 'Login', '2026-12-02 14:18:53.457298', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0224', 'Lantai Produksi', '2026-12-02 14:19:36.431042', 'Pesanan LG-261202-002 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0225', 'Logout', '2026-12-02 14:19:49.441423', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0226', 'Login', '2026-12-02 14:19:56.807543', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0227', 'Logout', '2026-12-02 14:20:17.933537', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0228', 'Login', '2026-12-02 14:20:26.205963', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0229', 'Logout', '2026-12-02 14:21:18.376462', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0230', 'Login', '2026-12-02 14:21:26.249748', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0231', 'Logout', '2026-12-02 14:21:54.481599', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0232', 'Login', '2026-12-02 14:22:01.978715', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0233', 'Logout', '2026-12-02 14:22:48.119345', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0234', 'Login', '2026-12-02 14:22:54.363523', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0235', 'Logout', '2026-12-02 14:31:34.856697', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0236', 'Login', '2026-12-02 14:31:47.616499', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0237', 'Login', '2026-12-02 14:33:43.494253', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0238', 'Logout', '2026-12-02 14:34:07.895898', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0239', 'Login', '2026-12-02 14:34:13.704274', 'User login ke sistem dari IP ::1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0240', 'Logout', '2026-12-02 14:35:12.449569', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0241', 'Login', '2026-12-02 14:35:24.476896', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0242', 'Logout', '2026-12-02 14:45:29.391426', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0243', 'Login', '2026-12-02 14:45:40.263843', 'User login ke sistem dari IP ::1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0244', 'Logout', '2026-12-02 14:50:53.295334', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0245', 'Login', '2026-12-02 15:10:17.721553', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0246', 'Logout', '2026-12-02 15:15:01.673903', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0247', 'Login', '2026-12-02 15:15:13.414743', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0248', 'Transaksi POS', '2026-12-02 15:20:48.440469', 'Membuat pesanan baru LG-261202-004 untuk pelanggan PEL-002', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0249', 'Logout', '2026-12-02 15:21:06.295795', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0250', 'Login', '2026-12-02 15:21:28.195641', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0251', 'Lantai Produksi', '2026-12-02 15:21:51.641591', 'Pesanan LG-261202-004 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0252', 'Lantai Produksi', '2026-12-02 15:23:09.916586', 'Pesanan LG-261202-003 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0253', 'Lantai Produksi', '2026-12-02 15:24:25.437065', 'Pesanan LG-261202-004 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0254', 'Lantai Produksi', '2026-12-02 15:24:35.225881', 'Pesanan LG-261202-003 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0255', 'Lantai Produksi', '2026-12-02 15:24:54.874403', 'Pesanan LG-261202-004 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0256', 'Logout', '2026-12-02 15:25:05.902798', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0257', 'Login', '2026-12-02 15:25:12.351493', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0258', 'Pengambilan Pesanan', '2026-12-02 15:25:54.253369', 'Pesanan LG-261202-004 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0259', 'Logout', '2026-12-02 15:27:48.770198', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0260', 'Login', '2026-12-02 15:27:56.162445', 'User login ke sistem dari IP 127.0.0.1', 'USR-001');
INSERT INTO public.log_aktivitas VALUES ('LOG-0261', 'Login', '2026-12-03 10:24:14.619938', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0262', 'Transaksi POS', '2026-12-03 10:35:34.568273', 'Membuat pesanan baru LG-261203-001 untuk pelanggan PEL-009', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0263', 'Logout', '2026-12-03 10:35:42.421491', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0264', 'Login', '2026-12-03 10:35:50.527009', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0265', 'Lantai Produksi', '2026-12-03 10:43:01.732265', 'Pesanan LG-261203-001 dimajukan dari Antrean ke Dicuci', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0266', 'Lantai Produksi', '2026-12-03 10:43:19.33768', 'Pesanan LG-261203-001 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0267', 'Lantai Produksi', '2026-12-03 10:43:23.456261', 'Pesanan LG-261203-001 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0268', 'Lantai Produksi', '2026-12-03 10:43:28.856343', 'Pesanan LG-261203-001 dimajukan dari Dicuci ke Disetrika', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0269', 'Lantai Produksi', '2026-12-03 10:50:02.388402', 'Pesanan LG-261203-001 dimajukan dari Disetrika ke Siap Diambil', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0270', 'Logout', '2026-12-03 10:50:16.402815', 'User keluar dari sistem', 'USR-003');
INSERT INTO public.log_aktivitas VALUES ('LOG-0271', 'Login', '2026-12-03 10:50:23.033233', 'User login ke sistem dari IP 127.0.0.1', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0272', 'Pengambilan Pesanan', '2026-12-03 10:50:30.889332', 'Pesanan LG-261203-001 diambil oleh pelanggan', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0273', 'Transaksi POS', '2026-12-03 10:53:29.852074', 'Membuat pesanan baru LG-261203-002 untuk pelanggan PEL-002', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0274', 'Logout', '2026-12-03 10:53:40.892286', 'User keluar dari sistem', 'USR-002');
INSERT INTO public.log_aktivitas VALUES ('LOG-0275', 'Login', '2026-12-03 10:53:47.652105', 'User login ke sistem dari IP 127.0.0.1', 'USR-003');


--
-- Data for Name: metode_pembayaran; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.metode_pembayaran VALUES ('MET-01', 'Tunai');
INSERT INTO public.metode_pembayaran VALUES ('MET-02', 'Transfer');
INSERT INTO public.metode_pembayaran VALUES ('MET-03', 'E-Wallet');


--
-- Data for Name: pelanggan; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.pelanggan VALUES ('PEL-001', 'Amanda Putri', '081234567890');
INSERT INTO public.pelanggan VALUES ('PEL-002', 'Bpk. Dimas', '081987654321');
INSERT INTO public.pelanggan VALUES ('PEL-003', 'Citra Kirana', '085611223344');
INSERT INTO public.pelanggan VALUES ('PEL-004', 'Rizky Febian', '087800112233');
INSERT INTO public.pelanggan VALUES ('PEL-006', 'Farid iqbal', '081217344567');
INSERT INTO public.pelanggan VALUES ('PEL-007', 'Iqbal', '08121733647');
INSERT INTO public.pelanggan VALUES ('PEL-008', 'Arya S', '0813637747');
INSERT INTO public.pelanggan VALUES ('PEL-009', 'Alya', '081217334789');


--
-- Data for Name: pembayaran; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.pembayaran VALUES ('PAY-001', '2026-11-14 20:22:33', 50000.00, 22000.00, 'LG-261114-001', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-002', '2026-11-16 15:22:33', 36000.00, 0.00, 'LG-261115-001', 'MET-02', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-003', '2026-11-17 11:05:28', 21000.00, 0.00, 'LG-261115-002', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-005', '2026-11-17 22:53:44', 50000.00, 26000.00, 'LG-261116-001', 'MET-01', 'USR-001');
INSERT INTO public.pembayaran VALUES ('PAY-006', '2026-11-17 23:11:08', 50000.00, 0.00, 'LG-261117-001', 'MET-03', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-007', '2026-11-18 07:32:22', 138000.00, 0.00, 'LG-261118-001', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-008', '2026-12-01 07:22:57.618938', 6500.00, 0.00, 'LG-261201-001', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-009', '2026-12-01 07:23:32.779745', 100000.00, 87000.00, 'LG-261201-002', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-010', '2026-12-01 07:46:06.436161', 6500.00, 0.00, 'LG-261201-003', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-011', '2026-12-01 09:59:58.695612', 250000.00, 135000.00, 'LG-261201-004', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-012', '2026-12-01 11:39:52.261783', 35000.00, 0.00, 'LG-261114-002', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-013', '2026-12-02 13:21:23.991484', 15000.00, 0.00, 'LG-261202-001', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-014', '2026-12-02 14:17:03.859499', 40000.00, 0.00, 'LG-261202-002', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-015', '2026-12-02 14:18:35.147392', 55000.00, 0.00, 'LG-261202-003', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-016', '2026-12-02 15:25:54.232135', 98000.00, 49000.00, 'LG-261202-004', 'MET-01', 'USR-002');
INSERT INTO public.pembayaran VALUES ('PAY-017', '2026-12-03 10:50:30.872729', 40000.00, 0.00, 'LG-261203-001', 'MET-01', 'USR-002');


--
-- Data for Name: pengeluaran; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.pengeluaran VALUES ('EXP-001', '2026-11-16 00:00:00', 'Sabun', 200000.00, 'USR-001', 'KP-02');
INSERT INTO public.pengeluaran VALUES ('EXP-002', '2026-12-01 00:00:00', 'Listrik bulan Desember', 200000.00, 'USR-001', 'KP-01');


--
-- Data for Name: pesanan; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.pesanan VALUES ('LG-261115-002', '2026-11-16 19:22:33', '2026-11-17 19:22:33', 'Selesai', 21000.00, 'Lunas', 'Rak A-01', 'Celana levis jangan disikat kasar', false, 'PEL-004', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261116-001', '2026-11-16 20:57:32', '2026-11-17 22:53:44', 'Selesai', 24000.00, 'Lunas', 'Rak A-01', 'Kilat: Gantung', true, 'PEL-006', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261117-001', '2026-11-17 23:11:08', '2026-11-17 23:13:08', 'Selesai', 50000.00, 'Lunas', 'Gantungan 2', 'Kilat: jangan di cuci pake sabun biasa', true, 'PEL-007', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261118-001', '2026-11-18 07:32:22', '2026-11-18 07:35:09', 'Selesai', 138000.00, 'Lunas', 'Rak A-01', 'Cuci Kering + Setrika: Pisahkan Putih, Gantung, Jangan Dilipat', false, 'PEL-008', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261203-001', '2026-12-03 10:35:34.533466', '2026-12-03 10:50:30.881243', 'Selesai', 40000.00, 'Lunas', 'Rak A-01', '', false, 'PEL-009', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261203-002', '2026-12-03 10:53:29.820914', '2026-12-04 10:53:29', 'Antrean', 58000.00, 'Belum Lunas', NULL, '', false, 'PEL-002', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261114-002', '2026-11-15 20:22:33', '2026-12-01 11:39:52.270789', 'Selesai', 35000.00, 'Lunas', 'Gantungan 1', 'Gunakan pewangi extra', false, 'PEL-002', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261201-001', '2026-12-01 07:22:57.618938', '2026-12-02 12:55:34.051475', 'Selesai', 6500.00, 'Lunas', 'Rak A-02', '', false, 'PEL-006', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261201-003', '2026-12-01 07:46:06.436161', '2026-12-02 13:46:53.889322', 'Selesai', 6500.00, 'Lunas', 'Rak A-01', '', false, 'PEL-008', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261201-002', '2026-12-01 07:23:32.779745', '2026-12-02 13:46:58.010914', 'Selesai', 13000.00, 'Lunas', 'Rak A-01', '', false, 'PEL-008', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261201-004', '2026-12-01 09:59:58.695612', '2026-12-02 13:47:01.912524', 'Selesai', 115000.00, 'Lunas', 'Rak A-01', '', true, 'PEL-004', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261115-001', '2026-11-16 15:22:33', '2026-12-02 13:47:07.059548', 'Selesai', 36000.00, 'Lunas', 'Rak A-01', 'Baju kerja disetrika rapi dan licin', true, 'PEL-003', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261114-001', '2026-11-14 20:22:33', '2026-12-02 13:47:11.995537', 'Selesai', 28000.00, 'Lunas', 'A1', 'Pisahkan baju putih', false, 'PEL-001', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261202-001', '2026-12-02 13:21:23.991484', '2026-12-03 13:21:23', 'Siap Diambil', 15000.00, 'Lunas', 'Rak C-01', '', false, 'PEL-006', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261202-002', '2026-12-02 14:17:03.859499', '2026-12-03 14:17:03', 'Siap Diambil', 40000.00, 'Lunas', 'Rak A-01', '', false, 'PEL-006', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261202-003', '2026-12-02 14:18:35.147392', '2026-12-03 14:18:35', 'Siap Diambil', 55000.00, 'Lunas', 'Rak A-02', '', false, 'PEL-008', 'USR-002');
INSERT INTO public.pesanan VALUES ('LG-261202-004', '2026-12-02 15:20:48.417468', '2026-12-02 15:25:54.241196', 'Selesai', 49000.00, 'Lunas', 'Gantungan 1', 'Cuci Kering + Setrika: Pisahkan Putih', false, 'PEL-002', 'USR-002');


--
-- Data for Name: riwayat_status; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.riwayat_status VALUES ('RW-001', 'Antrean', '2026-11-14 20:22:33', 'Pesanan diterima di kasir', 'LG-261114-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-002', 'Dicuci', '2026-11-15 08:22:33', 'Masuk mesin cuci 02', 'LG-261114-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-003', 'Disetrika', '2026-11-15 16:22:33', 'Sedang disetrika uap', 'LG-261114-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-004', 'Siap Diambil', '2026-11-15 20:22:33', 'Selesai di packing & ditaruh di Rak A1', 'LG-261114-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-005', 'Antrean', '2026-11-15 20:22:33', 'Pesanan diterima di kasir', 'LG-261114-002', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-006', 'Dicuci', '2026-11-16 14:22:33', 'Masuk mesin cuci 01', 'LG-261114-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-007', 'Antrean', '2026-11-16 15:22:33', 'Pesanan Express diterima', 'LG-261115-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-008', 'Dicuci', '2026-11-16 16:22:33', 'Cuci cepat express', 'LG-261115-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-009', 'Disetrika', '2026-11-16 19:22:33', 'Setrika uap prioritas kilat', 'LG-261115-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-010', 'Antrean', '2026-11-16 19:22:33', 'Pesanan reguler baru masuk', 'LG-261115-002', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-011', 'Antrean', '2026-11-16 20:57:32', 'Pesanan baru diterima di kasir', 'LG-261116-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-012', 'Dicuci', '2026-11-16 20:58:10', 'Cucian dimasukkan ke mesin cuci', 'LG-261116-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-013', 'Dicuci', '2026-11-16 20:58:36', 'Cucian dimasukkan ke mesin cuci', 'LG-261115-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-014', 'Siap Diambil', '2026-11-16 20:58:43', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261116-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-015', 'Siap Diambil', '2026-11-16 21:12:13', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261115-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-016', 'Disetrika', '2026-11-16 21:12:20', 'Cucian masuk ke tahap setrika uap', 'LG-261115-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-017', 'Siap Diambil', '2026-11-16 21:12:27', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261115-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-018', 'Disetrika', '2026-11-17 10:06:18', 'Cucian masuk ke tahap setrika uap', 'LG-261114-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-019', 'Selesai', '2026-11-17 11:05:28', 'Pesanan telah diambil oleh pelanggan', 'LG-261115-002', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-021', 'Selesai', '2026-11-17 22:53:44', 'Pesanan telah diambil oleh pelanggan', 'LG-261116-001', 'USR-001');
INSERT INTO public.riwayat_status VALUES ('RW-022', 'Antrean', '2026-11-17 23:11:08', 'Pesanan baru diterima di kasir', 'LG-261117-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-023', 'Dicuci', '2026-11-17 23:11:51', 'Cucian dimasukkan ke mesin cuci', 'LG-261117-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-024', 'Siap Diambil', '2026-11-17 23:12:29', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261117-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-025', 'Selesai', '2026-11-17 23:13:08', 'Pesanan telah diambil oleh pelanggan', 'LG-261117-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-026', 'Antrean', '2026-11-18 07:32:22', 'Pesanan baru diterima di kasir', 'LG-261118-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-027', 'Dicuci', '2026-11-18 07:32:42', 'Cucian dimasukkan ke mesin cuci', 'LG-261118-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-028', 'Siap Diambil', '2026-11-18 07:34:18', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261118-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-029', 'Selesai', '2026-11-18 07:35:09', 'Pesanan telah diambil oleh pelanggan', 'LG-261118-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-034', 'Siap Diambil', '2026-12-01 07:03:16.197799', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261114-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-035', 'Antrean', '2026-12-01 07:22:57.618938', 'Pesanan baru diterima di kasir', 'LG-261201-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-036', 'Antrean', '2026-12-01 07:23:32.779745', 'Pesanan baru diterima di kasir', 'LG-261201-002', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-037', 'Antrean', '2026-12-01 07:46:06.436161', 'Pesanan baru diterima di kasir', 'LG-261201-003', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-038', 'Antrean', '2026-12-01 09:59:58.695612', 'Pesanan baru diterima di kasir', 'LG-261201-004', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-039', 'Dicuci', '2026-12-01 10:00:36.499709', 'Cucian dimasukkan ke mesin cuci', 'LG-261201-004', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-040', 'Siap Diambil', '2026-12-01 10:00:49.379385', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261201-004', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-042', 'Dicuci', '2026-12-01 11:38:04.21727', 'Cucian dimasukkan ke mesin cuci', 'LG-261201-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-043', 'Disetrika', '2026-12-01 11:38:15.729751', 'Cucian masuk ke tahap setrika uap', 'LG-261201-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-044', 'Siap Diambil', '2026-12-01 11:38:30.34021', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261201-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-045', 'Selesai', '2026-12-01 11:39:52.270789', 'Pesanan telah diambil oleh pelanggan', 'LG-261114-002', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-046', 'Selesai', '2026-12-02 12:55:34.051475', 'Pesanan telah diambil oleh pelanggan', 'LG-261201-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-047', 'Dicuci', '2026-12-02 12:57:21.067033', 'Cucian dimasukkan ke mesin cuci', 'LG-261201-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-048', 'Disetrika', '2026-12-02 12:57:22.067726', 'Cucian masuk ke tahap setrika uap', 'LG-261201-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-049', 'Siap Diambil', '2026-12-02 12:57:25.261171', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261201-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-050', 'Dicuci', '2026-12-02 12:57:26.588045', 'Cucian dimasukkan ke mesin cuci', 'LG-261201-003', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-051', 'Disetrika', '2026-12-02 12:57:27.252603', 'Cucian masuk ke tahap setrika uap', 'LG-261201-003', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-052', 'Siap Diambil', '2026-12-02 12:57:29.332519', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261201-003', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-053', 'Antrean', '2026-12-02 13:21:23.991484', 'Pesanan baru diterima di kasir', 'LG-261202-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-054', 'Dicuci', '2026-12-02 13:21:58.045931', 'Cucian dimasukkan ke mesin cuci', 'LG-261202-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-055', 'Selesai', '2026-12-02 13:46:53.889322', 'Pesanan telah diambil oleh pelanggan', 'LG-261201-003', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-056', 'Selesai', '2026-12-02 13:46:58.010914', 'Pesanan telah diambil oleh pelanggan', 'LG-261201-002', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-057', 'Selesai', '2026-12-02 13:47:01.912524', 'Pesanan telah diambil oleh pelanggan', 'LG-261201-004', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-058', 'Selesai', '2026-12-02 13:47:07.059548', 'Pesanan telah diambil oleh pelanggan', 'LG-261115-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-059', 'Selesai', '2026-12-02 13:47:11.995537', 'Pesanan telah diambil oleh pelanggan', 'LG-261114-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-060', 'Antrean', '2026-12-02 14:17:03.859499', 'Pesanan baru diterima di kasir', 'LG-261202-002', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-061', 'Siap Diambil', '2026-12-02 14:17:53.579523', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261202-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-062', 'Dicuci', '2026-12-02 14:17:57.048105', 'Cucian dimasukkan ke mesin cuci', 'LG-261202-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-063', 'Antrean', '2026-12-02 14:18:35.147392', 'Pesanan baru diterima di kasir', 'LG-261202-003', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-064', 'Siap Diambil', '2026-12-02 14:19:36.389024', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261202-002', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-065', 'Antrean', '2026-12-02 15:20:48.417468', 'Pesanan baru diterima di kasir', 'LG-261202-004', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-066', 'Dicuci', '2026-12-02 15:21:51.601251', 'Cucian dimasukkan ke mesin cuci', 'LG-261202-004', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-067', 'Dicuci', '2026-12-02 15:23:09.90765', 'Cucian dimasukkan ke mesin cuci', 'LG-261202-003', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-068', 'Disetrika', '2026-12-02 15:24:25.425792', 'Cucian masuk ke tahap setrika uap', 'LG-261202-004', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-069', 'Siap Diambil', '2026-12-02 15:24:35.189364', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261202-003', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-070', 'Siap Diambil', '2026-12-02 15:24:54.861493', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261202-004', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-071', 'Selesai', '2026-12-02 15:25:54.241196', 'Pesanan telah diambil oleh pelanggan', 'LG-261202-004', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-072', 'Antrean', '2026-12-03 10:35:34.533466', 'Pesanan baru diterima di kasir', 'LG-261203-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-073', 'Dicuci', '2026-12-03 10:43:01.710778', 'Cucian dimasukkan ke mesin cuci', 'LG-261203-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-074', 'Disetrika', '2026-12-03 10:43:19.322759', 'Cucian masuk ke tahap setrika uap', 'LG-261203-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-075', 'Disetrika', '2026-12-03 10:43:23.446991', 'Cucian masuk ke tahap setrika uap', 'LG-261203-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-076', 'Disetrika', '2026-12-03 10:43:28.843585', 'Cucian masuk ke tahap setrika uap', 'LG-261203-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-077', 'Siap Diambil', '2026-12-03 10:50:02.375907', 'Cucian selesai disetrika dan dipacking rapi', 'LG-261203-001', 'USR-003');
INSERT INTO public.riwayat_status VALUES ('RW-078', 'Selesai', '2026-12-03 10:50:30.881243', 'Pesanan telah diambil oleh pelanggan', 'LG-261203-001', 'USR-002');
INSERT INTO public.riwayat_status VALUES ('RW-079', 'Antrean', '2026-12-03 10:53:29.820914', 'Pesanan baru diterima di kasir', 'LG-261203-002', 'USR-002');


--
-- Data for Name: role; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.role VALUES ('ADM', 'Admin');
INSERT INTO public.role VALUES ('KAS', 'Kasir');
INSERT INTO public.role VALUES ('PET', 'Petugas Produksi');


--
-- Name: anggota anggota_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.anggota
    ADD CONSTRAINT anggota_pkey PRIMARY KEY (id_anggota);


--
-- Name: anggota anggota_username_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.anggota
    ADD CONSTRAINT anggota_username_key UNIQUE (username);


--
-- Name: detail_pesanan detail_pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_pkey PRIMARY KEY (id_detail);


--
-- Name: kategori_layanan kategori_layanan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kategori_layanan
    ADD CONSTRAINT kategori_layanan_pkey PRIMARY KEY (id_kategori);


--
-- Name: kategori_pengeluaran kategori_pengeluaran_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kategori_pengeluaran
    ADD CONSTRAINT kategori_pengeluaran_pkey PRIMARY KEY (id_kategori_pengeluaran);


--
-- Name: layanan layanan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.layanan
    ADD CONSTRAINT layanan_pkey PRIMARY KEY (id_layanan);


--
-- Name: log_aktivitas log_aktivitas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.log_aktivitas
    ADD CONSTRAINT log_aktivitas_pkey PRIMARY KEY (id_log);


--
-- Name: metode_pembayaran metode_pembayaran_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.metode_pembayaran
    ADD CONSTRAINT metode_pembayaran_pkey PRIMARY KEY (id_metode);


--
-- Name: pelanggan pelanggan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pelanggan
    ADD CONSTRAINT pelanggan_pkey PRIMARY KEY (id_pelanggan);


--
-- Name: pembayaran pembayaran_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pkey PRIMARY KEY (id_pembayaran);


--
-- Name: pengeluaran pengeluaran_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran
    ADD CONSTRAINT pengeluaran_pkey PRIMARY KEY (id_pengeluaran);


--
-- Name: pesanan pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_pkey PRIMARY KEY (id_pesanan);


--
-- Name: riwayat_status riwayat_status_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.riwayat_status
    ADD CONSTRAINT riwayat_status_pkey PRIMARY KEY (id_riwayat);


--
-- Name: role role_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.role
    ADD CONSTRAINT role_pkey PRIMARY KEY (id_role);


--
-- Name: anggota anggota_id_role_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.anggota
    ADD CONSTRAINT anggota_id_role_fkey FOREIGN KEY (id_role) REFERENCES public.role(id_role) ON UPDATE CASCADE;


--
-- Name: detail_pesanan detail_pesanan_id_layanan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_id_layanan_fkey FOREIGN KEY (id_layanan) REFERENCES public.layanan(id_layanan) ON UPDATE CASCADE;


--
-- Name: detail_pesanan detail_pesanan_id_pesanan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_id_pesanan_fkey FOREIGN KEY (id_pesanan) REFERENCES public.pesanan(id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: layanan layanan_id_kategori_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.layanan
    ADD CONSTRAINT layanan_id_kategori_fkey FOREIGN KEY (id_kategori) REFERENCES public.kategori_layanan(id_kategori) ON UPDATE CASCADE;


--
-- Name: log_aktivitas log_aktivitas_id_anggota_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.log_aktivitas
    ADD CONSTRAINT log_aktivitas_id_anggota_fkey FOREIGN KEY (id_anggota) REFERENCES public.anggota(id_anggota) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- Name: pembayaran pembayaran_id_anggota_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_id_anggota_fkey FOREIGN KEY (id_anggota) REFERENCES public.anggota(id_anggota) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- Name: pembayaran pembayaran_id_metode_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_id_metode_fkey FOREIGN KEY (id_metode) REFERENCES public.metode_pembayaran(id_metode) ON UPDATE CASCADE;


--
-- Name: pembayaran pembayaran_id_pesanan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_id_pesanan_fkey FOREIGN KEY (id_pesanan) REFERENCES public.pesanan(id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: pengeluaran pengeluaran_id_anggota_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran
    ADD CONSTRAINT pengeluaran_id_anggota_fkey FOREIGN KEY (id_anggota) REFERENCES public.anggota(id_anggota) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- Name: pengeluaran pengeluaran_id_kategori_pengeluaran_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pengeluaran
    ADD CONSTRAINT pengeluaran_id_kategori_pengeluaran_fkey FOREIGN KEY (id_kategori_pengeluaran) REFERENCES public.kategori_pengeluaran(id_kategori_pengeluaran) ON UPDATE CASCADE;


--
-- Name: pesanan pesanan_id_anggota_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_id_anggota_fkey FOREIGN KEY (id_anggota) REFERENCES public.anggota(id_anggota) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- Name: pesanan pesanan_id_pelanggan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_id_pelanggan_fkey FOREIGN KEY (id_pelanggan) REFERENCES public.pelanggan(id_pelanggan) ON UPDATE CASCADE;


--
-- Name: riwayat_status riwayat_status_id_anggota_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.riwayat_status
    ADD CONSTRAINT riwayat_status_id_anggota_fkey FOREIGN KEY (id_anggota) REFERENCES public.anggota(id_anggota) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- Name: riwayat_status riwayat_status_id_pesanan_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.riwayat_status
    ADD CONSTRAINT riwayat_status_id_pesanan_fkey FOREIGN KEY (id_pesanan) REFERENCES public.pesanan(id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Schema extensions: service icon key, workflow mode, customer soft-archive, 24h WA notification tracking
--
ALTER TABLE public.layanan ADD COLUMN IF NOT EXISTS ikon character varying(50);
ALTER TABLE public.layanan ADD COLUMN IF NOT EXISTS alur_pengerjaan character varying(20) NOT NULL DEFAULT 'wash_iron';
ALTER TABLE public.pelanggan ADD COLUMN IF NOT EXISTS status_aktif smallint NOT NULL DEFAULT 1;
ALTER TABLE public.pesanan ADD COLUMN IF NOT EXISTS wa_notified_at timestamp without time zone;

UPDATE public.layanan SET ikon = 'cuci-setrika', alur_pengerjaan = 'wash_iron' WHERE id_layanan = 'LAY-01';
UPDATE public.layanan SET ikon = 'cuci-kering',  alur_pengerjaan = 'wash_only' WHERE id_layanan = 'LAY-02';
UPDATE public.layanan SET ikon = 'setrika',      alur_pengerjaan = 'iron_only' WHERE id_layanan = 'LAY-03';
UPDATE public.layanan SET ikon = 'bed-cover',    alur_pengerjaan = 'wash_only' WHERE id_layanan = 'LAY-04';
UPDATE public.layanan SET ikon = 'kilat',        alur_pengerjaan = 'wash_iron' WHERE id_layanan = 'LAY-06';
UPDATE public.layanan SET ikon = 'selimut',      alur_pengerjaan = 'wash_only' WHERE id_layanan = 'LAY-07';

--
-- PostgreSQL database dump complete
--

