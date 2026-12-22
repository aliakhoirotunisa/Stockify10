# Stockify10 — Inventory Management System

**Stockify10** adalah aplikasi manajemen persediaan barang berbasis web yang dikembangkan untuk membantu pengelolaan stok barang secara lebih terstruktur, akurat, dan efisien.

Aplikasi ini dikembangkan sebagai proyek Praktik Kerja Lapangan (PKL) di Seven Inc. Stockify10 bertujuan membantu menggantikan pencatatan stok secara manual maupun menggunakan spreadsheet dengan sistem yang terintegrasi.

---

## 1. Tujuan Aplikasi

Stockify10 dikembangkan untuk:

- Mempermudah pengelolaan data barang dan persediaan.
- Mempermudah pencatatan transaksi barang masuk dan barang keluar.
- Memantau perubahan jumlah stok barang.
- Mengurangi kesalahan pencatatan secara manual.
- Menyediakan informasi persediaan yang lebih terstruktur.
- Mempermudah pengawasan aktivitas pengguna melalui Audit Log.

## 2. Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.3.37 | Bahasa pemrograman backend |
| Laravel 10.50.5 | Framework aplikasi |
| MySQL Community Server 8.4.13 | Sistem manajemen database |
| HTML | Struktur halaman web |
| CSS | Styling antarmuka |
| JavaScript | Interaksi antarmuka |
| Tailwind CSS | Pendukung styling |
| Composer 2.11.4 | Pengelolaan dependensi PHP |
| Node.js dan npm | Pengelolaan dependensi frontend |
| Git dan GitHub | Version control dan penyimpanan source code |
| phpMyAdmin | Pengelolaan database melalui antarmuka web |

## 3. Fitur Utama

### A. Autentikasi dan Manajemen Akun
- Login dan logout pengguna.
- Pengelolaan akun berdasarkan peran pengguna.
- Perubahan dan pemulihan password.
- Login menggunakan Google.
- Pembatasan akses berdasarkan status akun aktif.
- Perlindungan terhadap akun administrator aktif terakhir.

### B. Dashboard
Menyediakan informasi ringkasan persediaan dan aktivitas sesuai hak akses masing-masing pengguna.

### C. Manajemen Data Master
- Manajemen produk.
- Manajemen kategori.
- Manajemen atribut produk.
- Manajemen supplier.
- Pengelolaan status aktif dan nonaktif.

### D. Transaksi Barang Masuk
- Pencatatan barang masuk.
- Pemilihan produk dan supplier.
- Pengelolaan status transaksi Pending dan Confirmed.
- Pembaruan stok setelah transaksi dikonfirmasi.

### E. Transaksi Barang Keluar
- Pencatatan barang keluar.
- Pemeriksaan ketersediaan stok.
- Pengelolaan status transaksi.
- Pengurangan stok setelah transaksi dikonfirmasi.
- Perlindungan agar stok tidak berkurang melebihi jumlah tersedia.

### F. Stock Opname
- Pencatatan hasil pemeriksaan stok.
- Perhitungan selisih stok.
- Penyesuaian jumlah stok berdasarkan proses stock opname.
- Pencatatan aktivitas ke Audit Log.

### G. Laporan
- Penyajian informasi transaksi dan persediaan.
- Rekapitulasi barang masuk dan barang keluar.
- Informasi stok barang.

### H. Audit Log
Mencatat aktivitas pengguna untuk membantu pengawasan dan penelusuran perubahan data.

### I. Import dan Export Data
Mendukung pengelolaan data menggunakan format Excel dan CSV sesuai fitur yang tersedia.

### J. Upload Gambar Produk
Mendukung pengunggahan dan penyimpanan gambar produk.

## 4. Hak Akses Pengguna

Stockify10 memiliki tiga role pengguna.

| Role | Tanggung Jawab |
|---|---|
| Admin | Mengelola pengguna, kategori, atribut, pengawasan sistem, dan pengelolaan data sesuai hak akses. |
| Manager Gudang | Mengelola operasional persediaan, produk, supplier, transaksi, dan laporan sesuai kewenangan. |
| Staff Gudang | Melaksanakan kegiatan operasional gudang, termasuk proses transaksi dan konfirmasi sesuai hak akses. |

Setiap role memiliki dashboard, menu, dan hak akses yang disesuaikan dengan tanggung jawabnya.

## 5. Alur Pengelolaan Transaksi

### Barang Masuk
1. Pengguna membuka menu Barang Masuk.
2. Pengguna memilih produk dan supplier.
3. Pengguna memasukkan jumlah barang.
4. Transaksi disimpan dengan status Pending.
5. Staff melakukan konfirmasi sesuai kewenangan.
6. Setelah dikonfirmasi, stok produk bertambah.

### Barang Keluar
1. Pengguna membuka menu Barang Keluar.
2. Pengguna memilih produk.
3. Pengguna memasukkan jumlah barang keluar.
4. Sistem memeriksa ketersediaan stok.
5. Transaksi disimpan dengan status Pending.
6. Staff melakukan konfirmasi sesuai kewenangan.
7. Setelah dikonfirmasi, stok produk berkurang.

Sistem mencegah transaksi keluar apabila stok tidak mencukupi.

## 6. Arsitektur Aplikasi

Stockify10 menggunakan pemisahan tanggung jawab berdasarkan beberapa komponen:

- **Controller:** menangani request dan response pengguna.
- **Service:** menangani proses dan aturan bisnis aplikasi.
- **Repository:** menangani komunikasi dan pengambilan data dari database.
- **Model:** merepresentasikan data dan hubungan antartabel.
- **View:** menampilkan antarmuka aplikasi kepada pengguna.

Pendekatan tersebut membantu menjaga struktur kode agar lebih terorganisasi dan mudah dikelola.

## 7. Struktur Database

Database utama yang digunakan adalah `stockify`.

Tabel utama dan pendukung:

| No. | Nama Tabel | Fungsi |
|---:|---|---|
| 1 | users | Menyimpan data pengguna |
| 2 | products | Menyimpan data produk |
| 3 | categories | Menyimpan kategori produk |
| 4 | attributes | Menyimpan atribut produk |
| 5 | product_attributes | Relasi produk dan atribut |
| 6 | suppliers | Menyimpan data supplier |
| 7 | incomings | Menyimpan transaksi barang masuk |
| 8 | outgoings | Menyimpan transaksi barang keluar |
| 9 | stock_opnames | Menyimpan data stock opname |
| 10 | audit_logs | Menyimpan riwayat aktivitas |
| 11 | migrations | Mencatat migrasi database Laravel |
| 12 | password_reset_tokens | Mendukung pemulihan password |
| 13 | failed_jobs | Mencatat pekerjaan queue yang gagal |
| 14 | personal_access_tokens | Menyimpan token akses |

Database Stockify10 telah dipindahkan dan diverifikasi menggunakan MySQL Community Server 8.4.13.

Hasil verifikasi migrasi:
- 14 tabel berhasil ditemukan.
- 478 baris data teridentifikasi.
- 10 Foreign Key ditemukan.
- Tidak ditemukan referensi yatim pada sepuluh relasi yang diperiksa.

## 8. Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP 8.1 atau lebih baru.
- Composer.
- MySQL 8.4 LTS.
- Node.js dan npm.
- Git.
- Lingkungan server lokal yang mendukung PHP dan MySQL.

**Versi lingkungan pengembangan Stockify10:**

- PHP 8.3.37.
- Laravel 10.50.5.
- Composer 2.11.4.
- MySQL Community Server 8.4.13.
- Node.js dan npm.

## 9. Cara Instalasi dan Menjalankan Aplikasi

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
DB_PORT=3307
DB_DATABASE=stockify
DB_USERNAME=stockify_app
DB_PASSWORD=GANTI_DENGAN_PASSWORD_DATABASE
```

**Catatan konfigurasi database:**

- Port `3307` merupakan port MySQL pada lingkungan pengembangan yang digunakan dalam pengembangan Stockify10.
- Apabila MySQL menggunakan port lain, sesuaikan nilai `DB_PORT`.
- Gunakan akun database khusus aplikasi.
- Password database tidak boleh dimasukkan ke repository GitHub.
- Jangan mengunggah file `.env` ke repository.

### 5. Membuat Database dan Akun MySQL

Masuk ke MySQL sebagai administrator:

```bash
mysql -h 127.0.0.1 -P 3307 -u root -p
```

Buat database:

```sql
CREATE DATABASE stockify
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Buat akun aplikasi:

```sql
CREATE USER 'stockify_app'@'127.0.0.1'
IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';
```

Berikan hak akses pada database Stockify:

```sql
GRANT ALL PRIVILEGES ON stockify.*
TO 'stockify_app'@'127.0.0.1';
```

Gunakan password yang sama pada konfigurasi `DB_PASSWORD` dalam file `.env`.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Jalankan Migrasi Database

Untuk instalasi baru dengan database kosong:

```bash
php artisan migrate
```

Perintah tersebut membuat struktur tabel berdasarkan file migration Laravel.

**Peringatan:** jangan menggunakan `php artisan migrate:fresh` pada database yang sudah berisi data penting karena perintah tersebut dapat menghapus seluruh tabel.

### 8. Persiapan Akun Admin Pertama

Pada instalasi dengan database baru, akun Admin pertama perlu dibuat secara manual karena Stockify10 tidak menyediakan registrasi pengguna secara mandiri.

Jalankan Laravel Tinker:

```bash
php artisan tinker
```

Kemudian buat akun administrator dengan mengganti nama, email, dan password sesuai kebutuhan:

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Administrator',
    'email' => 'admin@stockify.local',
    'password' => Hash::make('GANTI_DENGAN_PASSWORD_KUAT'),
    'role' => 'admin',
    'is_active' => true,
]);
```

Keluar dari Tinker:

```php
exit
```

**Catatan:**
- Langkah ini hanya diperlukan untuk database baru yang belum memiliki akun Admin.
- Jangan membuat akun dengan email yang sudah terdaftar.
- Jangan menjalankan perintah pembuatan akun yang sama berulang kali.
- Untuk database yang sudah memiliki akun Admin, langkah ini dapat dilewati.

### 9. Membuat Storage Link

```bash
php artisan storage:link
```

Langkah ini diperlukan agar file gambar yang disimpan pada public storage dapat diakses melalui aplikasi. Jika storage link sudah tersedia, tidak perlu membuatnya kembali.

### 10. Build Frontend

```bash
npm run build
```

### 11. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 10. Pengujian Aplikasi

Pengujian dilakukan menggunakan PHPUnit untuk memeriksa proses dan aturan bisnis pada berbagai fitur Stockify10.

Jalankan pengujian dengan perintah:

```bash
php artisan test
```

**Hasil pengujian terakhir:**

| Keterangan | Hasil |
|---|---:|
| Tests Passed | 72 |
| Assertions | 199 |
| Tests Failed | 0 |
| Durasi pengujian terakhir | 20.91 detik |

Pengujian mencakup:

- Attribute Service.
- Audit Log Service.
- Authentication Service.
- Category Service.
- Dashboard Service.
- Incoming Service.
- Outgoing Service.
- Product Service.
- Report Service.
- Stock Opname Service.
- Supplier Service.
- User Service.
- Feature Testing.
- Google Authentication.

**Catatan:** pengujian otomatis menggunakan SQLite in-memory berdasarkan konfigurasi `phpunit.xml`. Hasil tersebut merupakan pengujian fungsi aplikasi, bukan pengujian langsung terhadap database MySQL produksi.

## 11. Informasi Migrasi Database

Dalam proses pengembangan, database Stockify10 yang sebelumnya menggunakan MariaDB telah dipindahkan ke MySQL Community Server 8.4.13.

Proses migrasi meliputi:

1. Pembuatan backup database MariaDB.
2. Instalasi dan konfigurasi MySQL Server.
3. Pembuatan database tujuan.
4. Pemindahan struktur tabel dan data.
5. Pemeriksaan jumlah tabel dan baris data.
6. Pemeriksaan Foreign Key.
7. Penyesuaian konfigurasi koneksi Laravel.
8. Pengujian koneksi aplikasi.
9. Pengujian kembali fitur dan aplikasi.

Database MariaDB lama dipertahankan sebagai cadangan selama proses migrasi dan verifikasi.

## 12. Pengembangan dan Pemeliharaan

Untuk menjaga kestabilan aplikasi, perubahan kode sebaiknya dilakukan secara bertahap.

Sebelum melakukan perubahan besar:

- Buat backup source code dan database.
- Periksa perubahan konfigurasi.
- Jalankan pengujian otomatis.
- Periksa fungsi sesuai hak akses setiap role.
- Hindari mengubah atau menghapus data produksi tanpa backup.

## 13. Repository GitHub

Source code Stockify10 dapat diakses melalui GitHub:

**[Stockify10 — GitHub Repository](https://github.com/aliakhoirotunisa/Stockify10)**

Repository digunakan untuk menyimpan source code, dokumentasi, serta riwayat pengembangan aplikasi.

---

**Stockify10 — Inventory Management System**

Aplikasi manajemen persediaan barang untuk membantu pengelolaan data produk, transaksi, dan pemantauan stok secara lebih terstruktur.