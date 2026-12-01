# Dokumentasi & Penjelasan Proyek — LaundryGo Aqua

Dokumen ini disusun sebagai panduan presentasi dan penjelasan teknis proyek **LaundryGo Aqua** (`d:\laragon\www\laundreyGo-main`) menggunakan database **PostgreSQL (`db_laundryGo`)**.

---

## 1. Penjelasan Singkat Project

### a. Latar Belakang dan Permasalahan yang Diselesaikan
Pada usaha laundry konvensional (seperti studi kasus **Adi Laundry - Karangploso, Malang**), pencatatan transaksi, antrean cucian, posisi penyimpanan di rak, hingga rekapitulasi keuangan sering kali masih dilakukan secara manual (nota kertas atau buku tulis). Hal ini menimbulkan beberapa permasalahan utama:
- **Risiko nota hilang atau salah hitung** saat penerimaan cucian di kasir maupun saat pelunasan pengambilan.
- **Kesulitan melacak status cucian** (apakah masih antre, sedang dicuci, disetrika, atau sudah siap diambil di rak mana).
- **Antrean prioritas (Kilat/Express) sering terlewat** karena tidak ada pengingat batas waktu (SLA) yang terstruktur.
- **Rekapitulasi keuangan lambat dan rawan selisih** antara omzet masuk, piutang pelanggan (*Belum Lunas*), dan pengeluaran operasional harian.

**LaundryGo Aqua** hadir untuk mendigitalkan seluruh siklus operasional laundry dari kasir depan hingga lantai produksi dan laporan keuangan dalam satu sistem terintegrasi.

### b. Tujuan dan Target Pengguna
- **Tujuan**: Mempercepat layanan kasir, menjaga ketepatan waktu pengerjaan (SLA), meminimalkan kesalahan pencatatan status/pembayaran, serta menyajikan laporan laba rugi secara real-time.
- **Target Pengguna**:
  1. **Admin / Pemilik Laundry**: Memantau omzet, piutang, pengeluaran, laporan laba rugi, tarif layanan, dan mengelola akun staf.
  2. **Kasir**: Melayani transaksi penerimaan cucian (POS), cetak nota, serta serah terima & pelunasan cucian di rak pengambilan.
  3. **Petugas Produksi (Operator)**: Memproses antrean cucian di mesin cuci dan setrika uap, lalu menempatkan cucian ke nomor rak yang sesuai.
  4. **Pelanggan (Publik)**: Melacak status cucian secara mandiri tanpa perlu login melalui nomor nota.

### c. Fitur Utama Aplikasi
1. **Kasir Point of Sale (POS)** (`?page=pos`): Pencarian pelanggan cepat, tambah pelanggan baru instan, keranjang multi-layanan, perhitungan SLA otomatis, opsi prioritas Kilat (6 jam), catatan khusus, pembayaran fleksibel (Lunas / Bayar Nanti), serta pintasan keyboard (`F2`, `F3`, `N`, `/`, `Esc`).
2. **Bento-Grid Dashboard** (`?page=dashboard`): Ringkasan metrik harian (Omzet Hari Ini, Antrean Aktif, Siap Diambil, Total Piutang) dan grafik tren 14 hari (Omzet vs Pengeluaran).
3. **Lantai Produksi (Operator Floor)** (`?page=produksi`): Papan alur 3 tahap (*Antrean &rarr; Dicuci &rarr; Disetrika*) hingga penempatan ke nomor rak (*Siap Diambil*).
4. **Cucian Selesai & Rak Pengambilan** (`?page=pesanan&action=selesai`): Filter berdasarkan rak, proses serah terima ke pelanggan sekaligus pelunasan piutang, dan integrasi pesan WhatsApp.
5. **Buku Pengeluaran & Laporan Keuangan** (`?page=pengeluaran`, `?page=laporan`): Pencatatan biaya operasional, filter periode tanggal, rincian metode pembayaran, dan perhitungan laba bersih.
6. **Pelacakan Nota Publik** (`?page=tracking`): Halaman tanpa login untuk mengecek progres pengerjaan cucian, lokasi rak, dan estimasi selesai.

---

## 2. Database PostgreSQL

Aplikasi terhubung ke database PostgreSQL bernama **`db_laundryGo`** (PostgreSQL 17.0, port `5432`).

### a. Struktur Database
Database terdiri dari **13 tabel** yang saling berelasi:
1. `role` — Daftar peran/hak akses staf (`ADM`, `KAS`, `PET`).
2. `anggota` — Data akun staf/pengguna sistem.
3. `log_aktivitas` — Jejak audit (*audit trail*) aktivitas pengguna di sistem.
4. `pelanggan` — Master data pelanggan laundry.
5. `kategori_layanan` — Pengelompokan layanan (mis. Kiloan, Satuan, Kilat).
6. `layanan` — Daftar tarif, satuan (`kg`/`pcs`), dan estimasi waktu pengerjaan (jam).
7. `pesanan` — Header transaksi cucian (tanggal masuk/keluar, status cucian, status pembayaran, total harga, lokasi rak, flag kilat).
8. `detail_pesanan` — Rincian item layanan pada setiap pesanan.
9. `metode_pembayaran` — Master metode bayar (Tunai, Transfer, E-Wallet).
10. `pembayaran` — Catatan transaksi pembayaran dan kembalian.
11. `kategori_pengeluaran` — Kategori biaya operasional (Detergen, Listrik/Air, Gaji, Servis).
12. `pengeluaran` — Catatan pengeluaran kas operasional.
13. `riwayat_status` — Timeline perpindahan status setiap pesanan lengkap dengan waktu dan petugas.

### b. ERD dan Relasi Antar Tabel

```mermaid
erDiagram
    role ||--o{ anggota : "memiliki"
    anggota ||--o{ log_aktivitas : "mencatat"
    anggota ||--o{ pesanan : "melayani"
    anggota ||--o{ pembayaran : "memproses"
    anggota ||--o{ pengeluaran : "mencatat"
    anggota ||--o{ riwayat_status : "memperbarui"

    pelanggan ||--o{ pesanan : "membuat"
    kategori_layanan ||--o{ layanan : "mengelompokkan"
    pesanan ||--o{ detail_pesanan : "memiliki"
    layanan ||--o{ detail_pesanan : "terpilih_di"

    pesanan ||--o{ pembayaran : "dibayar_melalui"
    metode_pembayaran ||--o{ pembayaran : "digunakan_pada"

    pesanan ||--o{ riwayat_status : "memiliki_timeline"
    kategori_pengeluaran ||--o{ pengeluaran : "mengelompokkan"
```

### c. Primary Key dan Foreign Key

| No | Tabel | Primary Key (PK) | Foreign Key (FK) & Referensi |
| :--- | :--- | :--- | :--- |
| 1 | `role` | `id_role` | — |
| 2 | `anggota` | `id_anggota` | `id_role` &rarr; `role(id_role)` |
| 3 | `log_aktivitas` | `id_log` | `id_anggota` &rarr; `anggota(id_anggota)` |
| 4 | `pelanggan` | `id_pelanggan` | — |
| 5 | `kategori_layanan` | `id_kategori` | — |
| 6 | `layanan` | `id_layanan` | `id_kategori` &rarr; `kategori_layanan(id_kategori)` |
| 7 | `pesanan` | `id_pesanan` | `id_pelanggan` &rarr; `pelanggan(id_pelanggan)`, `id_anggota` &rarr; `anggota(id_anggota)` |
| 8 | `detail_pesanan` | `id_detail` | `id_pesanan` &rarr; `pesanan(id_pesanan)`, `id_layanan` &rarr; `layanan(id_layanan)` |
| 9 | `metode_pembayaran` | `id_metode` | — |
| 10 | `pembayaran` | `id_pembayaran` | `id_pesanan` &rarr; `pesanan(id_pesanan)`, `id_metode` &rarr; `metode_pembayaran(id_metode)`, `id_anggota` &rarr; `anggota(id_anggota)` |
| 11 | `kategori_pengeluaran` | `id_kategori_pengeluaran` | — |
| 12 | `pengeluaran` | `id_pengeluaran` | `id_anggota` &rarr; `anggota(id_anggota)`, `id_kategori_pengeluaran` &rarr; `kategori_pengeluaran(id_kategori_pengeluaran)` |
| 13 | `riwayat_status` | `id_riwayat` | `id_pesanan` &rarr; `pesanan(id_pesanan)`, `id_anggota` &rarr; `anggota(id_anggota)` |

### d. Contoh Data yang Digunakan (Data Riil di `db_laundryGo`)

- **Tabel `role`**:
  - `ADM` | `Admin`
  - `KAS` | `Kasir`
  - `PET` | `Petugas Produksi`

- **Tabel `anggota`**:
  - `USR-001` | `admin` | `Administrator Utama` | Role: `ADM`
  - `USR-002` | `kasir` | `Kasir Outlet` | Role: `KAS`
  - `USR-003` | `petugas` | `Petugas Produksi` | Role: `PET`

- **Tabel `layanan`**:
  - `LAY-01` | `Cuci Kering + Setrika` | Rp 6.500 / `kg` | Estimasi: `24` jam
  - `LAY-02` | `Cuci Kering Saja` | Rp 5.000 / `kg` | Estimasi: `24` jam
  - `LAY-03` | `Setrika Saja` | Rp 4.500 / `kg` | Estimasi: `24` jam
  - `LAY-04` | `Bed Cover` | Rp 25.000 / `pcs` | Estimasi: `24` jam
  - `LAY-06` | `Kilat` | Rp 10.000 / `kg` | Estimasi: `6` jam
  - `LAY-07` | `Selimut` | Rp 15.000 / `pcs` | Estimasi: `24` jam

- **Tabel `pesanan` (contoh)**:
  - `LG-261114-001` | Status: `Siap Diambil` | Total: Rp 28.000 | `Lunas` | Rak: `A1` | Kilat: `false` | Pelanggan: `PEL-001`
  - `LG-261114-002` | Status: `Disetrika` | Total: Rp 35.000 | `Belum Lunas` | Rak: `-` | Kilat: `false` | Pelanggan: `PEL-002`
  - `LG-261115-001` | Status: `Siap Diambil` | Total: Rp 36.000 | `Lunas` | Rak: `Rak A-01` | Kilat: `true` | Pelanggan: `PEL-003`

### e. Query Penting yang Mendukung Aplikasi

1. **Antrean Produksi dengan Prioritas Kilat & Deadline Terdekat** (`app/Models/Pesanan.php`):
   ```sql
   SELECT ps.*, p.nama_pelanggan, p.no_telepon,
          (SELECT STRING_AGG(CONCAT(l.nama_layanan, ' (', dp.jumlah, ' ', l.satuan, ')'), ', ')
           FROM detail_pesanan dp
           JOIN layanan l ON dp.id_layanan = l.id_layanan
           WHERE dp.id_pesanan = ps.id_pesanan) AS rincian_item
   FROM pesanan ps
   JOIN pelanggan p ON ps.id_pelanggan = p.id_pelanggan
   WHERE ps.status_cucian IN ('Antrean', 'Dicuci', 'Disetrika')
   ORDER BY ps.is_kilat DESC, ps.tanggal_keluar ASC, ps.tanggal_masuk ASC;
   ```
2. **Row-Level Locking untuk Mencegah Double Payment** (`Pesanan::bayarPelunasan`):
   ```sql
   SELECT status_pembayaran FROM pesanan WHERE id_pesanan = :id FOR UPDATE;
   ```
   Digunakan di dalam `BEGIN TRANSACTION ... COMMIT` agar pelunasan tidak tercatat ganda jika tombol diklik dua kali secara bersamaan.
3. **Agregasi Metrik Dashboard & Omzet** (`Pesanan::getMetrics`):
   ```sql
   SELECT COALESCE(SUM(jumlah_bayar - uang_kembalian), 0) AS omzet_today
   FROM pembayaran
   WHERE DATE(tanggal_pembayaran) = CURRENT_DATE;
   ```
4. **Pencarian Pelanggan Case-Insensitive PostgreSQL** (`Pelanggan::search`):
   ```sql
   SELECT * FROM pelanggan
   WHERE nama_pelanggan ILIKE :kw OR no_telepon ILIKE :kw
   ORDER BY nama_pelanggan ASC LIMIT 20;
   ```
5. **Rekapitulasi Laporan Keuangan per Metode Bayar** (`LaporanController::index`):
   ```sql
   SELECT mp.nama_metode,
          COALESCE(SUM(pb.jumlah_bayar - pb.uang_kembalian), 0) AS total,
          COUNT(pb.id_pembayaran) AS jumlah_trx
   FROM metode_pembayaran mp
   LEFT JOIN pembayaran pb ON mp.id_metode = pb.id_metode
        AND DATE(pb.tanggal_pembayaran) BETWEEN :start AND :end
   GROUP BY mp.id_metode, mp.nama_metode
   ORDER BY total DESC;
   ```

---

## 3. Web Application

### a. Teknologi yang Digunakan
- **Backend**: PHP 8.3 Native dengan arsitektur **MVC (Model-View-Controller)** ringan tanpa framework eksternal.
- **Database & Driver**: PostgreSQL 17.0 dihubungkan melalui **PDO (`pdo_pgsql`)** dengan *prepared statements* (mencegah SQL Injection).
- **Frontend**: HTML5, **Pure Native CSS** (tanpa Bootstrap/Tailwind, menggunakan CSS custom properties/tokens di `assets/css/`), serta **Vanilla JavaScript** (`assets/js/app.js`, `assets/js/pos.js`, `assets/js/orders.js`) dengan Fetch API untuk aksi interaktif tanpa reload halaman.
- **Visualisasi Grafik**: SVG Native Chart pada Dashboard (tanpa library chart eksternal).

### b. Arsitektur / Alur Sederhana Aplikasi
1. **Front Controller (`index.php`)**: Seluruh request masuk ke `index.php` dengan parameter query string `?page=<nama_halaman>&action=<aksi>`.
2. **Core Layer (`app/Core/`)**:
   - `Database.php`: Pola *Singleton* untuk koneksi PDO PostgreSQL serta helper `query()`, `fetch()`, dan `execute()`.
   - `Auth.php`: Manajemen session login dan pembatasan hak akses berbasis role (*RBAC*): `Admin`, `Kasir`, `Petugas Produksi`.
   - `Helper.php`: Pembentuk URL, format Rupiah, tanggal Indonesia, perhitungan SLA, validasi nomor HP/nota, dan generator ID otomatis.
   - `View.php`: Merender file tampilan di `app/Views/` beserta layout (`header`, `sidebar`, `topbar`, `footer`).
3. **Controllers (`app/Controllers/`) & Models (`app/Models/`)**: Controller memvalidasi input dan hak akses, memanggil Model untuk berinteraksi dengan PostgreSQL, mencatat audit log di `log_aktivitas`, lalu mengirim data ke View atau mengembalikan JSON untuk request AJAX.

### c. Fitur Utama dan Cara Kerjanya
- **Alur Transaksi POS (`PosController->store`)**: Kasir memilih pelanggan & layanan &rarr; sistem menghitung total harga & deadline SLA &rarr; transaksi disimpan secara *atomic* (`beginTransaction`) ke tabel `pesanan`, `detail_pesanan`, `riwayat_status`, dan `pembayaran` (jika langsung lunas).
- **Alur Produksi (`ProduksiController->advance`)**: Operator memajukan status dari `Antrean` &rarr; `Dicuci` &rarr; `Disetrika` &rarr; `Siap Diambil` (dengan memilih nomor rak). Setiap perubahan memperbarui `pesanan.status_cucian` dan menambah baris baru di `riwayat_status`.
- **Alur Serah Terima (`PesananController->ambil`)**: Jika status pembayaran masih `Belum Lunas`, sistem mewajibkan input pembayaran pelunasan terlebih dahulu sebelum status pesanan diubah menjadi `Selesai`.

---

## 4. Demo Aplikasi

### a. Menjalankan Aplikasi Secara Langsung
1. Pastikan layanan **PostgreSQL** aktif pada port `5432` dengan database **`db_laundryGo`**.
2. Aplikasi dijalankan melalui web server lokal PHP pada alamat:
   - **`http://127.0.0.1:8085/index.php`** (atau via Laragon `http://localhost/laundreyGo-main`).
3. **Akun Login Demo**:
   - **Admin**: username `admin` | password `admin123`
   - **Kasir**: username `kasir` | password `123456`
   - **Petugas Produksi**: username `petugas` | password `123456`

### b. Skenario Demonstrasi Fitur Utama
1. **Login sebagai Admin/Kasir** di halaman awal.
2. **Buat Pesanan di POS (`?page=pos`)**: Pilih pelanggan, tambah layanan (mis. *Cuci Kering + Setrika* `3.5 kg`), pilih *Bayar Saat Ambil (Belum Lunas)* atau *Bayar Sekarang (Lunas)*, lalu simpan.
3. **Proses di Lantai Produksi (`?page=produksi`)**: Pindahkan pesanan baru dari tahap *Antrean* &rarr; *Dicuci* &rarr; *Disetrika* &rarr; pilih **Rak A1** sehingga berstatus *Siap Diambil*.
4. **Serah Terima di Rak Pengambilan (`?page=pesanan&action=selesai`)**: Filter rak, lakukan pelunasan (jika belum lunas), dan selesaikan pesanan.
5. **Cek Dashboard & Laporan (`?page=dashboard`, `?page=laporan`)**: Tunjukkan angka omzet, piutang, dan grafik langsung berubah sesuai transaksi yang baru dilakukan.
6. **Cek Pelacakan Publik (`?page=tracking&nota=LG-261114-001`)**: Tunjukkan pelanggan bisa melihat status cucian dan nomor rak tanpa login.

### c. Keterhubungan Aplikasi dengan PostgreSQL
- Konfigurasi koneksi berada di `config/database.php` (`driver: pgsql`, `host: 127.0.0.1`, `port: 5432`, `database: db_laundryGo`, `username: faiza`).
- Setiap aksi di web langsung menulis dan membaca data dari tabel PostgreSQL (bukan data statis/dummy). Hal ini dapat dibuktikan secara langsung dengan menjalankan query `SELECT` pada tabel `pesanan`, `riwayat_status`, `pembayaran`, dan `log_aktivitas` di `psql` atau DBeaver sesaat setelah transaksi dilakukan di browser.

---

## 5. Evaluasi dan Pengembangan

### a. Kendala yang Ditemui Selama Pengerjaan
1. **Perbedaan Konfigurasi Koneksi Database**: File `config/database.php` sebelumnya mengarah ke database `laundrygo` dengan user `postgres`, sedangkan instance PostgreSQL lokal menggunakan database `db_laundryGo` dengan role `faiza`.
2. **Sisa Sintaks MySQL pada Query Model**: Terdapat beberapa query di `app/Models/Pesanan.php` dan `app/Models/Pengeluaran.php` yang masih mengandung sintaks MySQL/hasil konversi kurang tepat, seperti `NOW() - INTERVAL '1 day'(CURRENT_DATE, INTERVAL 1 DAY)`, format `TO_CHAR(..., '%Y-%m')` (seharusnya `'YYYY-MM'`), serta perbandingan boolean `ps.is_kilat = 1` (PostgreSQL mensyaratkan `TRUE`/`FALSE`).
3. **Skrip Migrasi SQL Tidak Tersedia di Repo**: Folder `database/` yang disebutkan di `README.md` belum ada di dalam direktori proyek saat ini karena skema sudah langsung berada di PostgreSQL `db_laundryGo`.

### b. Solusi yang Telah Dilakukan
1. Menyesuaikan `config/database.php` agar terhubung langsung ke database PostgreSQL **`db_laundryGo`** pada `127.0.0.1:5432` dengan role **`faiza`**.
2. Memperbaiki query PostgreSQL di `app/Models/Pesanan.php` (memperbaiki sintaks `CURRENT_DATE - INTERVAL '1 day'`, `CURRENT_DATE - INTERVAL '14 days'`, dan `ps.is_kilat = TRUE`) serta di `app/Models/Pengeluaran.php` (mengubah `'%Y-%m'` menjadi `'YYYY-MM'`).
3. Menguji seluruh query Model melalui PHP CLI dan memverifikasi halaman web merespons dengan status **HTTP 200 OK**.

### c. Kekurangan Aplikasi Saat Ini
- **Belum ada fitur antar-jemput (delivery/pickup)** beserta pelacakan lokasi kurir/pelanggan.
- **Notifikasi WhatsApp masih semi-otomatis** (membuka tautan `wa.me`, belum terintegrasi dengan WhatsApp Gateway API).
- **Ekspor laporan baru mendukung cetak/PDF browser**, belum tersedia ekspor langsung ke format Excel/CSV.
- **Belum mendukung multi-cabang/multi-outlet** (data outlet masih bersifat tunggal di `config/app.php`).

### d. Ide Pengembangan Selanjutnya (Termasuk Pemanfaatan Data Spasial / PostGIS)
1. **Integrasi Data Spasial dengan Ekstensi PostGIS**:
   - Menambahkan kolom bertipe `GEOMETRY(Point, 4326)` pada tabel `pelanggan` (koordinat rumah pelanggan) dan tabel `outlet` (lokasi gerai Adi Laundry).
   - **Perhitungan Jarak & Ongkir Otomatis**: Menggunakan fungsi `ST_Distance` (atau `ST_DistanceSphere`) untuk menghitung jarak dari gerai ke alamat pelanggan guna menentukan biaya antar-jemput secara otomatis.
   - **Zona Layanan (Geofencing / Radius)**: Menggunakan `ST_DWithin` untuk mengecek apakah alamat pelanggan masih berada dalam radius layanan gratis ongkir (mis. radius 3 km dari Karangploso).
   - **Pemetaan Sebaran Pelanggan (Heatmap)**: Menampilkan peta interaktif (Leaflet.js + GeoJSON dari `ST_AsGeoJSON`) untuk melihat area dengan permintaan laundry tertinggi sebagai dasar strategi promosi atau pembukaan cabang baru.
   - **Optimasi Rute Kurir**: Mengelompokkan pengantaran cucian yang berdekatan secara geografis agar kurir lebih efisien.
2. **Pengembangan Fitur Lainnya**:
   - Integrasi **QRIS dinamis** dan **WhatsApp Gateway** untuk notifikasi otomatis saat cucian masuk rak.
   - Ekspor laporan keuangan ke **Excel/CSV** serta dukungan **multi-outlet**.
