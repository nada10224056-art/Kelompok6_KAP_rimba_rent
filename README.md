# Rimba Rent — Platform Sewa Alat Camping & Perlengkapan Outdoor

Website penyewaan alat camping dan perlengkapan pendakian gunung berbasis **PHP Native & MySQL/MariaDB** dengan arsitektur antarmuka **Traveloka Design System**.

---

## Fitur Utama

### 1. Halaman Pengunjung & Member (`Frontend`)
- **Super Search Omnibox:**
  - **Cari Paket Camping:** Pilih paket (`Paket A` s/d `Paket H` atau semua paket) dan rentang tanggal sewa melalui **Kalender 2 Bulan Interaktif** ala Traveloka untuk melihat ketersediaan paket sebelum lanjut ke *checkout*.
  - **Cek Jadwal Bulanan:** Cek sisa kuota harian untuk setiap paket berdasarkan bulan dan tahun.
  - **Lacak Kode Booking:** Lacak status pesanan dan pembayaran secara *real-time* menggunakan kode booking (`SYWL-XXXXXXXX`).
- **Kupon Pengguna Baru:** Fitur salin kode voucher (`RIMBAYUK`, `CAMPSERU`, `WEEKENDHEMAT`) yang memotong total tagihan secara otomatis saat pemesanan.
- **Katalog Paket Interaktif:** Filter berdasarkan kapasitas orang, pencarian alat, pengurutan harga/rating, dan modal rincian perlengkapan.
- **Alur Checkout 3 Langkah:** Pilih Paket & Jadwal $\rightarrow$ Konfirmasi Identitas Penyewa $\rightarrow$ Pembayaran & E-Voucher Resmi.
- **Pembayaran Transfer Bank, E-Wallet & QRIS:** Dilengkapi panduan pembayaran QRIS standar nasional, salin nomor rekening 1-klik, unggah bukti transfer dengan *preview* gambar, serta cetak **E-Voucher Resmi** ukuran A4.
- **Pusat Bantuan:** Formulir pengiriman pesan dari pengunjung yang langsung masuk ke kotak masuk Admin.

### 2. Panel Pengelola (`Backend Admin`)
- **Dashboard Operasional:** Ringkasan total pendapatan lunas, total transaksi, pesanan menunggu verifikasi, dan jumlah member.
- **Kelola Pesanan (`orders.php`):** Filter status pesanan, lihat *pop-up* foto bukti transfer, verifikasi/ubah status pembayaran, dan hapus pesanan.
- **Kelola Jadwal & Kuota (`kuota.php`):** Tambah/perbarui kuota harian per paket dan hapus jadwal kuota.
- **Katalog Paket & Pengaturan Web (`interface.php`):** Tambah paket baru, ubah nama/harga/deskripsi/foto paket, hapus paket, serta ubah profil perusahaan & *background hero*.
- **Laporan Keuangan Standar (`laporan.php`):** Rekapitulasi pendapatan bersih dengan format cetak PDF resmi lengkap dengan Kop Surat dan blok pengesahan tanda tangan.
- **Data Member & Kotak Masuk Pesan (`users.php` & `pesan.php`):** Kelola data penyewa terdaftar dan balas pesan masuk pelanggan.

---

## Panduan Instalasi di Windows (XAMPP)

Kode proyek ini **sudah dikonfigurasi otomatis** di `config/database.php` agar langsung berjalan di **XAMPP Windows** (`user: root`, password kosong `""`, port `3306`) maupun **MAMP macOS** tanpa perlu mengubah kode koneksi.

### Langkah 1: Persiapan Aplikasi XAMPP
1. Pastikan aplikasi **XAMPP** sudah terinstal di laptop Windows.
2. Buka **XAMPP Control Panel**, lalu klik tombol **Start** pada baris:
   - **Apache**
   - **MySQL**
   *(Pastikan kedua modul tersebut berubah warna menjadi hijau).*

### Langkah 2: Simpan Folder Proyek di `htdocs`
Pilih salah satu cara berikut:
- **Cara A (Menggunakan Git Clone):**
  Buka Terminal / Command Prompt / Git Bash, lalu jalankan:
  ```bash
  cd C:\xampp\htdocs
  git clone https://github.com/Cundil/rimba_rent.git
  ```
- **Cara B (Download ZIP dari GitHub):**
  1. Buka `https://github.com/Cundil/rimba_rent`, klik tombol hijau **Code** $\rightarrow$ **Download ZIP**.
  2. Ekstrak file ZIP tersebut ke dalam folder `C:\xampp\htdocs\`.
  3. Pastikan nama foldernya adalah **`rimba_rent`** sehingga lokasinya menjadi `C:\xampp\htdocs\rimba_rent`.

### Langkah 3: Buat & Import Database di phpMyAdmin
1. Buka browser (Chrome/Edge) dan akses alamat:
   http://localhost/phpmyadmin
2. Klik menu **Databases** (atau **Basis Data**) di bagian atas.
3. Pada kolom *Create database*, ketik nama database:
   ```text
   rimba_rent
   ```
   Lalu klik tombol **Create** (Buat).
4. Setelah database `rimba_rent` terpilih di sebelah kiri, klik tab **Import** di menu bagian atas.
5. Klik tombol **Choose File** (Pilih File), lalu arahkan ke file SQL yang ada di dalam folder proyek:
   ```text
   C:\xampp\htdocs\rimba_rent\database\rimba_rent.sql
   ```
6. Gulir ke paling bawah lalu klik tombol **Import** (atau **Go** / **Kirim**).
7. Tunggu hingga muncul pesan hijau bahwa seluruh tabel dan *view* berhasil diimpor.

### Langkah 4: Jalankan Website di Browser
Setelah database selesai diimpor, buka alamat berikut di browser:
- **Halaman Utama (User):** http://localhost/rimba_rent/
- **Halaman Login Member:** http://localhost/rimba_rent/user/login.php
- **Halaman Login Admin:** http://localhost/rimba_rent/admin/login.php

---

## Akun Bawaan untuk Pengujian

| Peran | Username / Email | Password | URL Login |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` | `/rimba_rent/admin/login.php` |
| **User / Member** | `fs@gmail.com` | `123` | `/rimba_rent/user/login.php` |

---

## Struktur Database (`rimba_rent`)

Database `rimba_rent` terdiri dari **7 Tabel Utama** dan **1 View Laporan**:

1. **`admin`** — Menyimpan data akun pengelola website (`id`, `username`, `password` MD5, `nama_lengkap`, `created_at`).
2. **`users`** — Menyimpan data member/penyewa (`id`, `nama_lengkap`, `tanggal_lahir`, `alamat`, `jenis_kelamin`, `jenis_identitas`, `no_identitas`, `no_hp`, `email`, `password` MD5, `created_at`).
3. **`paket`** — Menyimpan katalog paket camping Paket A s/d Paket H (`id`, `nama_paket`, `deskripsi`, `harga`, `foto_paket`, `created_at`).
4. **`kuota`** — Menyimpan jadwal dan kuota unit harian per paket (`id`, `tanggal_ambil`, `tanggal_kembali`, `paket_id`, `kuota_total`, `kuota_terpakai`).
5. **`orders`** — Menyimpan transaksi pemesanan alat camping (`id`, `kode_booking`, `user_id`, `paket_id`, `tanggal_naik`, `tanggal_turun`, `total_harga`, `status_pembayaran`, `bukti_pembayaran`, `created_at`).
6. **`pesan`** — Menyimpan pesan/pertanyaan dari pengunjung melalui fitur Pusat Bantuan (`id`, `nama`, `email`, `pesan`, `status`, `created_at`).
7. **`interface_settings`** — Menyimpan konfigurasi identitas perusahaan, alamat basecamp, peraturan sewa, logo, dan gambar *hero background* (`id`, `logo_perusahaan`, `nama_perusahaan`, `alamat_perusahaan`, `warna_tema`, `background_home`, `deskripsi_perusahaan`, `peraturan_sewa`, `updated_at`).
8. **`laporan_orders` (SQL VIEW)** — Menggabungkan tabel `orders`, `users`, dan `paket` secara otomatis untuk ditampilkan pada menu Laporan Keuangan Admin.
