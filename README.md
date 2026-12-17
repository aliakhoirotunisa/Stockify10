# Stockify — Inventory Management System

**Stockify** adalah aplikasi manajemen persediaan barang berbasis web yang digunakan untuk membantu proses pengelolaan data produk, supplier, transaksi barang masuk dan keluar, serta pemantauan stok barang.

Aplikasi ini dikembangkan menggunakan Laravel 10 dengan tampilan antarmuka bernuansa navy dan biru laut.

## Fitur Aplikasi

### 1. Login dan Hak Akses Pengguna
Stockify memiliki tiga jenis pengguna dengan hak akses berbeda:
- **Admin:** Mengelola data master, pengguna, serta memantau aktivitas aplikasi.
- **Manajer Gudang:** Mengelola dan memantau persediaan serta aktivitas gudang sesuai hak aksesnya.
- **Staff Gudang:** Melaksanakan proses operasional gudang, termasuk konfirmasi transaksi barang masuk dan keluar.

### 2. Dashboard
Menampilkan ringkasan informasi persediaan dan aktivitas gudang sesuai peran pengguna.

### 3. Manajemen Data Master
- Data produk.
- Data kategori.
- Data atribut produk.
- Data supplier.
- Data pengguna.

### 4. Pengelolaan Persediaan
- Pencatatan barang masuk.
- Pencatatan barang keluar.
- Konfirmasi transaksi oleh Staff Gudang.
- Pembaruan stok berdasarkan transaksi yang dikonfirmasi.
- Pengaturan batas minimum stok.
- Pengelolaan status aktif dan nonaktif produk serta supplier.

### 5. Stock Opname
Mencatat hasil pemeriksaan stok fisik dan membandingkannya dengan stok dalam sistem.

### 6. Laporan dan Audit Log
- Menampilkan laporan persediaan dan transaksi.
- Ekspor laporan.
- Import data produk melalui CSV dan Excel.
- Mencatat aktivitas perubahan data melalui Audit Log.

### 7. Pengelolaan Akun
Mendukung proses login, logout, serta pemulihan dan penggantian kata sandi.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3 | Bahasa pemrograman backend |
| Laravel 10 | Framework aplikasi |
| MySQL | Database |
| HTML, CSS, JavaScript | Pengembangan antarmuka |
| Tailwind CSS | Styling antarmuka |
| Flowbite | Komponen UI |
| Vite | Pengelolaan aset frontend |
| Composer | Pengelolaan dependensi PHP |
| Node.js dan npm | Pengelolaan dependensi frontend |
| Git dan GitHub | Version control dan penyimpanan repository |
| XAMPP | Lingkungan server lokal |

## Arsitektur Aplikasi

Stockify menerapkan pola arsitektur **Controller–Service–Repository** untuk memisahkan tanggung jawab kode:

- **Controller:** Menangani request dan response aplikasi.
- **Service:** Menangani proses dan aturan bisnis.
- **Repository:** Menangani komunikasi dan pengambilan data dari database.

## Persyaratan Sistem

Pastikan perangkat telah memiliki:
- PHP 8.2 atau lebih baru.
- Composer.
- MySQL.
- Node.js dan npm.
- Git.

## Cara Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/aliakhoirotunisa/Stockify10.git
```

Masuk ke folder proyek:

```bash
cd Stockify10
```

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Install Dependensi Frontend

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`, kemudian sesuaikan konfigurasi database MySQL.

Contoh konfigurasi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockify
DB_USERNAME=root
DB_PASSWORD=
```

Buat database bernama `stockify` melalui phpMyAdmin atau MySQL.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Jalankan Migrasi Database

```bash
php artisan migrate
```

### 7. Build Aset Frontend

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Pengujian

Pengujian aplikasi dilakukan menggunakan PHPUnit untuk memeriksa proses dan aturan bisnis pada berbagai fitur.

Hasil pengujian terakhir yang tercatat:

- **67 test passed**
- **161 assertions**
- **0 failed**

## Repository

Source code Stockify dapat dilihat melalui GitHub:

[https://github.com/aliakhoirotunisa/Stockify10](https://github.com/aliakhoirotunisa/Stockify10)

---

**Stockify — Inventory Management System**

Aplikasi Manajemen Stok Barang.