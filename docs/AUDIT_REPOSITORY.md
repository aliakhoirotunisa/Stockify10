# LAPORAN AUDIT REPOSITORY GITHUB STOCKIFY10

## 1. Identitas Proyek

- **Nama Proyek:** Stockify10 – Inventory Management System
- **Repository:** https://github.com/aliakhoirotunisa/Stockify10
- **Branch Pemeriksaan:** develop
- **Tanggal Audit:** 19 Desember 2026
- **Tujuan:** Memeriksa kelengkapan repository, struktur folder, dokumentasi, konfigurasi Git, keamanan repository, dependensi Composer, dan kondisi GitHub.

## 2. Tujuan Audit

Audit repository dilakukan untuk memastikan source code dan dokumentasi proyek Stockify10 tersimpan dengan baik di GitHub, struktur proyek terorganisasi, konfigurasi Git sesuai kebutuhan, serta potensi masalah keamanan dan dependensi dapat diidentifikasi.

## 3. Hasil Pemeriksaan

### Tahap 1 – Kelengkapan Repository

**Temuan:**
- File utama Laravel tersedia.
- Migration, seeder, dan file pengujian ditemukan.
- README.md telah memuat informasi instalasi dan dokumentasi proyek.

**Kesimpulan:** Komponen utama repository tersedia.

### Tahap 2 – Struktur Folder dan Dokumentasi

**Temuan:**
- Folder utama Laravel tersedia.
- Folder modul sesuai dengan fitur Stockify.
- Ditemukan beberapa file backup.
- Belum tersedia panduan pengguna terpisah.

**Tindak lanjut:** Dokumentasi audit repository dan panduan pengguna perlu disiapkan secara terpisah.

### Tahap 3 – Pemeriksaan .gitignore

**Temuan:**
- File .env, vendor, node_modules, dan file build terabaikan oleh Git.
- File backup yang diperiksa tidak dilacak Git.

**Kesimpulan:** Konfigurasi .gitignore telah diperiksa untuk mencegah file lokal dan file yang tidak diperlukan masuk ke repository.

### Tahap 4 – Keamanan Repository

**Temuan awal:**
- Tidak ditemukan pola secret yang diperiksa pada file terlacak.
- File .env tidak termasuk file terlacak.
- Terdapat entri GOOGLE_REDIRECT_URI ganda di .env.example, keduanya kosong.
- Pemeriksaan pola tidak menjamin seluruh kemungkinan kebocoran secret telah ditemukan.

**Tindak lanjut:**
- Entri GOOGLE_REDIRECT_URI ganda diperbaiki.
- GOOGLE_CLIENT_ID ditambahkan pada .env.example.
- Perubahan konfigurasi autentikasi Google dan pengamanan akun tidak aktif juga dilakukan.

### Tahap 5 – Pemeriksaan Dependensi Composer

**Temuan awal:**
- composer.json valid.
- Persyaratan platform terpenuhi.
- Composer berhasil diperbarui ke versi 2.11.4.
- Ditemukan advisori keamanan pada Laravel 10.50.5 dan Carbon 2.73.0 yang belum terselesaikan pada saat pemeriksaan.
- Tidak ada pembaruan paket proyek yang diterapkan pada tahap audit tersebut.

**Kesimpulan:** Pemeriksaan dependensi telah dilakukan. Advisori yang ditemukan perlu ditindaklanjuti dan tidak boleh dianggap selesai sebelum diverifikasi kembali.

### Tahap 6 – Kondisi GitHub

**Temuan awal:**
- Repository GitHub bersifat Private pada saat pemeriksaan awal.
- Branch main dan develop tersedia.
- Pada pemeriksaan awal, repository GitHub bersifat Private.
- Pada pemeriksaan lanjutan tanggal 19 Desember 2026, repository terlihat bersifat Public.
- Branch main dan develop tersedia.
- Pada pemeriksaan awal, develop memiliki dua commit tambahan dibandingkan main.
- Pada pemeriksaan lanjutan, develop memiliki tiga commit tambahan dibandingkan main.- Branch develop memiliki dua commit tambahan dibandingkan main.
- Enam file masih memiliki perubahan lokal yang belum di-commit.
- git diff --check tidak melaporkan kesalahan whitespace, tetapi memberikan dua peringatan CRLF/LF.

**Tindak lanjut setelah pemeriksaan:**
- Enam file perubahan telah di-commit dan di-push ke branch develop.
- Commit: f4b96d1.
- Pesan commit: Improve Google authentication security and tests.
- Pengujian terkait autentikasi Google menghasilkan 13 passed, 46 assertions, dan 0 failed sebelum commit.

## 4. Bukti Tindak Lanjut

Perubahan yang telah dikirim ke branch develop mencakup:

1. .env.example
2. app/Services/AuthService.php
3. resources/views/auth/login.blade.php
4. routes/web.php
5. tests/Unit/AuthServiceTest.php
6. tests/Feature/GoogleAuthTest.php

Commit dapat diperiksa melalui:

https://github.com/aliakhoirotunisa/Stockify10/commit/f4b96d1

## 5. Kesimpulan

Audit repository Stockify10 telah mencakup enam aspek pemeriksaan, yaitu kelengkapan repository, struktur folder dan dokumentasi, konfigurasi .gitignore, keamanan repository, dependensi Composer, serta kondisi GitHub.

Hasil audit menunjukkan bahwa komponen utama proyek telah tersedia dan beberapa temuan telah ditindaklanjuti. Namun, dokumentasi pengguna terpisah dan penyelesaian advisori keamanan dependensi masih perlu diperhatikan.

Laporan ini menjadi bukti proses pemeriksaan dan perbaikan repository selama pengembangan proyek Stockify10.

## 6. Catatan

Status dan temuan dalam laporan ini mengacu pada hasil pemeriksaan tanggal 19 Desember 2026. Perubahan setelah tanggal tersebut perlu dicatat sebagai pembaruan atau tindak lanjut audit.
