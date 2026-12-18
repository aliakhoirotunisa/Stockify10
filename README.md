# Stockify — Inventory Management System

**Stockify** adalah aplikasi manajemen persediaan barang berbasis web yang dirancang untuk membantu pengelolaan data produk, supplier, transaksi barang masuk dan keluar, serta pemantauan stok secara terstruktur.

Aplikasi ini dikembangkan menggunakan Laravel 10 dengan antarmuka bernuansa navy dan biru laut. Stockify menerapkan sistem hak akses berdasarkan peran pengguna untuk mendukung kegiatan administrasi dan operasional gudang.

---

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
- Konfirmasi transaksi barang masuk dan keluar.
- Pembaruan stok berdasarkan transaksi yang dikonfirmasi.
- Pengaturan batas minimum stok.
- Pengelolaan status aktif dan nonaktif produk serta supplier.

### 5. Stock Opname

Mencatat hasil pemeriksaan stok fisik dan membandingkannya dengan stok yang tercatat di dalam sistem.

### 6. Laporan dan Audit Log

- Menampilkan laporan persediaan dan transaksi.
- Ekspor laporan.
- Import data produk melalui CSV dan Excel.
- Mencatat aktivitas perubahan data melalui Audit Log.

### 7. Pengelolaan Akun

- Login dan logout.
- Pemulihan kata sandi.
- Penggantian kata sandi.
- Pengelolaan status aktif pengguna.

### 8. Pengelolaan Gambar Produk

Mendukung unggah, penyimpanan, penampilan, dan penghapusan gambar produk.

---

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

---

## Arsitektur Aplikasi

Stockify menerapkan pola arsitektur **Controller–Service–Repository** untuk memisahkan tanggung jawab kode agar aplikasi lebih terstruktur dan mudah dipelihara.

- **Controller:** Menangani request dan response dari pengguna.
- **Service:** Menangani proses dan aturan bisnis aplikasi.
- **Repository:** Menangani komunikasi dan pengambilan data dari database.
- **Model:** Merepresentasikan data dan hubungan antartabel database.
- **View:** Menampilkan antarmuka aplikasi kepada pengguna.

---

## Struktur Folder Utama

```text
Stockify10/
├── app/
│   ├── Exports/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Imports/
│   ├── Models/
│   ├── Repositories/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
│   ├── Feature/
│   └── Unit/
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── README.md
```

---

## Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP 8.1 atau lebih baru.
- Composer.
- MySQL.
- Node.js dan npm.
- Git.
- XAMPP atau lingkungan server lokal yang mendukung PHP dan MySQL.

**Versi lingkungan pengembangan Stockify:**

- PHP 8.3.37.
- Laravel 10.50.5.
- Composer 2.11.3.
- MySQL.
- Node.js dan npm.

---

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

Salin file `.env.example` menjadi `.env`.

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Sesuaikan konfigurasi database MySQL pada file `.env`:

```env
APP_NAME=Stockify
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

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

Perintah ini membuat tabel database sesuai file migration yang tersedia.

### 7. Persiapan Akun Admin Pertama

Pada instalasi dengan database baru, akun Admin pertama perlu dibuat secara manual karena Stockify belum menyediakan fitur registrasi pengguna secara mandiri.

Setelah migrasi database selesai, jalankan Laravel Tinker:

```bash
php artisan tinker
```

Buat akun Admin pertama:

```php
\App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@example.com',
    'password' => 'GANTI_DENGAN_PASSWORD_KUAT',
    'role' => 'admin',
    'is_active' => true,
]);
```

Sesuaikan nama, email, dan password dengan kredensial yang akan digunakan. Gunakan password yang kuat dan jangan menyimpan password pribadi di repository GitHub.

Keluar dari Laravel Tinker:

```php
exit
```

**Catatan:**
- Langkah ini hanya diperlukan untuk database baru yang belum memiliki akun Admin.
- Jangan menjalankan perintah pembuatan akun yang sama berulang kali karena email pengguna harus unik.
- Untuk database yang sudah memiliki akun Admin, langkah ini dapat dilewati.
- Setelah akun Admin tersedia, pengguna dapat login dan mengelola akun pengguna lainnya melalui aplikasi.

### 8. Hubungkan Penyimpanan Gambar

```bash
php artisan storage:link
```

Perintah ini membuat symbolic link agar gambar produk yang tersimpan pada disk `public` dapat diakses melalui browser.

### 9. Build Aset Frontend

```bash
npm run build
```

### 10. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

---

## Pengujian Aplikasi

Pengujian dilakukan menggunakan PHPUnit untuk memeriksa proses dan aturan bisnis pada berbagai fitur Stockify.

Jalankan pengujian dengan perintah:

```bash
php artisan test
```

**Hasil pengujian terakhir yang tercatat:**

- 67 test passed.
- 161 assertions.
- 0 failed.

---

## Repository GitHub

Source code Stockify dapat diakses melalui GitHub:

[Stockify10 — GitHub Repository](https://github.com/aliakhoirotunisa/Stockify10)

---

## Pengembang

**Stockify — Inventory Management System**

Aplikasi Manajemen Stok Barang.

Dikembangkan sebagai proyek Praktik Kerja Lapangan (PKL).