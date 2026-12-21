# LAPORAN AUDIT REPOSITORY GITHUB STOCKIFY10

## 1. Identitas Proyek

- **Nama Proyek:** Stockify10 – Inventory Management System
- **Repository:** https://github.com/aliakhoirotunisa/Stockify10
- **Branch Pemeriksaan:** `develop`
- **Tanggal Pembaruan Laporan:** 20 Desember 2026
- **Framework:** Laravel 10.50.5

## 2. Tujuan Audit

Audit repository dilakukan untuk memastikan kelengkapan file proyek, kesesuaian struktur folder, ketersediaan dokumentasi, pengaturan Git, keamanan repository, kondisi dependensi Composer, serta sinkronisasi repository lokal dengan GitHub.

Audit ini juga bertujuan untuk mendokumentasikan hasil pemeriksaan, perubahan yang telah dilakukan, temuan yang masih memerlukan tindak lanjut, dan rekomendasi pemeliharaan proyek.

## 3. Hasil Pemeriksaan

### Tahap 1 – Kelengkapan Repository

**Status: Sudah diperiksa**

Repository telah memiliki komponen utama aplikasi Laravel 10, meliputi:

- Folder `app` untuk kode aplikasi.
- Folder `bootstrap` dan `config` untuk konfigurasi.
- Folder `database` untuk migrations, seeders, dan factories.
- Folder `resources` untuk tampilan aplikasi.
- Folder `routes` untuk pengaturan routing.
- Folder `tests` untuk pengujian aplikasi.
- File `composer.json` dan `composer.lock` untuk dependensi PHP.
- File `package.json` untuk dependensi frontend.
- File `README.md` sebagai dokumentasi awal proyek.

Komponen utama proyek telah tersedia di repository.

### Tahap 2 – Struktur Folder dan Dokumentasi

**Status: Sudah diperiksa**

Struktur folder mengikuti struktur standar Laravel dan telah memuat berbagai modul aplikasi Stockify10.

Dokumentasi yang tersedia antara lain:

- `README.md` sebagai dokumentasi pengenalan dan instalasi proyek.
- `docs/AUDIT_REPOSITORY.md` sebagai laporan audit repository.

Catatan:

- File backup ditemukan dalam lingkungan lokal, tetapi telah diatur agar tidak ikut dilacak oleh Git.
- Panduan penggunaan aplikasi secara terpisah masih menjadi pekerjaan dokumentasi berikutnya.
- Dokumen pendukung PKL lainnya akan diselesaikan pada tahap dokumentasi proyek.

### Tahap 3 – Pemeriksaan `.gitignore`

**Status: Sudah diperiksa**

File `.gitignore` telah mengatur agar file dan folder yang tidak seharusnya masuk ke repository dikecualikan, antara lain:

- `.env`
- `vendor/`
- `node_modules/`
- File hasil build dan cache tertentu.
- File dan folder backup yang telah ditentukan.

Pemeriksaan juga menunjukkan bahwa `.env` tidak dilacak oleh Git.

### Tahap 4 – Keamanan Repository

**Status: Pemeriksaan selesai, dengan catatan**

Pemeriksaan dilakukan terhadap file yang dilacak Git menggunakan pola pencarian untuk mendeteksi kemungkinan credential atau secret.

Hasil pemeriksaan:

- Tidak ditemukan kecocokan pola secret pada file terlacak yang diperiksa.
- File `.env` tidak masuk ke repository.
- File `.env.example` digunakan sebagai template konfigurasi.
- Duplikasi konfigurasi `GOOGLE_REDIRECT_URI` pada `.env.example` telah diperbaiki.
- Placeholder `GOOGLE_CLIENT_ID` telah ditambahkan.
- Pengamanan autentikasi Google dan pemeriksaan status akun tidak aktif telah diterapkan.

Catatan:

Pemeriksaan pola secret tidak menjamin seluruh kemungkinan secret telah terdeteksi. Credential produksi tetap harus disimpan melalui environment variable dan tidak ditulis langsung di repository.

### Tahap 5 – Pemeriksaan Dependensi Composer

**Status: Pemeriksaan selesai, temuan keamanan dicatat untuk tindak lanjut**

Pemeriksaan dependensi dilakukan menggunakan perintah Composer, antara lain:

- `composer validate`
- `composer show`
- `composer audit --locked`
- `composer outdated --direct`

Hasil pemeriksaan:

- `composer.json` dinyatakan valid.
- Versi Laravel yang digunakan adalah `10.50.5`.
- Versi Carbon yang digunakan adalah `2.73.0`.
- Ditemukan 37 advisori keamanan pada dua package:
  - `laravel/framework`: 35 advisori.
  - `nesbot/carbon`: 2 advisori.

Pemeriksaan juga menunjukkan adanya pembaruan yang tersedia untuk beberapa dependensi. Namun, pembaruan versi mayor framework dan package tidak langsung diterapkan karena perlu mempertimbangkan kompatibilitas dengan aplikasi dan dependensi lainnya.

**Keputusan tindak lanjut:**

Untuk menjaga kestabilan aplikasi selama penyelesaian proyek PKL, Laravel 10.50.5 dipertahankan sementara.

Laravel 10 mensyaratkan Carbon versi 2 melalui dependensi `^2.67`. Oleh karena itu, perpindahan ke Carbon versi mayor 3 tidak dapat dilakukan secara langsung tanpa evaluasi kompatibilitas lebih lanjut.

Tidak dilakukan upgrade besar framework maupun perubahan dependency dalam tahap audit ini.

Temuan advisori tetap dicatat sebagai risiko keamanan yang memerlukan evaluasi dan tindak lanjut. Hasil pemeriksaan tersebut tidak otomatis membuktikan bahwa seluruh kelemahan dapat dieksploitasi pada konfigurasi Stockify10 saat ini.

**Rekomendasi:**

1. Mengevaluasi pembaruan Laravel dan dependency pada tahap pemeliharaan berikutnya.
2. Memeriksa kompatibilitas package sebelum melakukan upgrade.
3. Membuat backup sebelum perubahan dependency.
4. Melakukan pengujian ulang fitur utama setelah upgrade, termasuk autentikasi, hak akses pengguna, transaksi stok, impor-ekspor, dan pengujian otomatis.
5. Memantau advisori keamanan terbaru secara berkala.

### Tahap 6 – Kondisi GitHub

**Status: Sudah diperiksa berdasarkan pemeriksaan branch sebelumnya**

Repository memiliki dua branch utama:

- `main`
- `develop`

Hasil pemeriksaan branch sebelumnya:

- Branch aktif lokal: `develop`.
- Branch `develop` melacak `origin/develop`.
- Branch `main` melacak `origin/main`.
- Commit lokal `develop`: `0b68c47`.
- Commit lokal `main`: `01ebe83`.

Berdasarkan perbandingan riwayat commit sebelumnya:

- Branch `develop` memiliki empat commit tambahan dibandingkan `main`.
- Tidak ditemukan commit unik pada `main` yang belum terdapat pada `develop`.

Pemeriksaan status repository sebelumnya menunjukkan working tree bersih dan branch `develop` telah sinkron dengan `origin/develop`.

Catatan:

Data branch dan commit di atas merupakan hasil pemeriksaan sebelumnya. Setelah laporan audit diperbarui, status Git perlu diperiksa kembali sebelum perubahan di-commit dan di-push.

Penggabungan branch belum dilakukan dalam rangkaian pemeriksaan tersebut.

## 4. Bukti Tindak Lanjut

Beberapa perubahan yang telah tercatat selama proses penyempurnaan repository antara lain:

- Perbaikan konfigurasi `.env.example`.
- Penyempurnaan keamanan autentikasi Google.
- Penyesuaian proses autentikasi pada `AuthService`.
- Penyesuaian tampilan login.
- Penyesuaian routing autentikasi.
- Penambahan dan penyempurnaan pengujian autentikasi Google.
- Penambahan dokumentasi audit repository.

Commit `f4b96d1` mencatat perubahan terkait keamanan autentikasi Google dan pengujian, sedangkan commit `0b68c47` mencatat penambahan dokumentasi audit repository.

Pemeriksaan `git diff --check` sebelumnya tidak menunjukkan kesalahan whitespace. Terdapat peringatan perbedaan format akhir baris CRLF dan LF, tetapi bukan kesalahan isi file.

## 5. Kesimpulan

Berdasarkan pemeriksaan yang telah dilakukan, repository GitHub Stockify10 telah memiliki komponen utama aplikasi, struktur folder Laravel, konfigurasi Git, dokumentasi awal, serta riwayat pengembangan pada branch `develop`.

Pemeriksaan telah mencakup kelengkapan repository, struktur folder, dokumentasi, pengaturan `.gitignore`, pola secret, autentikasi, dependensi Composer, dan kondisi branch GitHub.

Pada pemeriksaan dependensi ditemukan 37 advisori keamanan pada dua package. Untuk menjaga kestabilan aplikasi selama penyelesaian proyek PKL, Laravel 10.50.5 tetap digunakan sementara. Temuan tersebut telah dicatat sebagai risiko yang perlu dievaluasi dan ditindaklanjuti pada tahap pemeliharaan berikutnya.

Dengan demikian, pemeriksaan utama repository telah dilaksanakan dan hasilnya didokumentasikan. Audit administratif telah diselesaikan berdasarkan validasi akhir laporan, pemeriksaan status Git, dan pengujian aplikasi. Temuan advisori keamanan Composer tetap dicatat sebagai risiko yang memerlukan tindak lanjut. Namun, penyelesaian audit dokumentasi tidak berarti seluruh advisori keamanan telah diperbaiki atau aplikasi bebas dari risiko keamanan.

Panduan penggunaan aplikasi dan dokumen pendukung PKL lainnya merupakan pekerjaan dokumentasi terpisah yang akan diselesaikan pada tahap berikutnya.

## 6. Catatan

- Tanggal pembaruan laporan: 20 Desember 2026.
- Branch pemeriksaan: `develop`.
- Versi Laravel: `10.50.5`.
- Versi Carbon: `2.73.0`.
- Pemeriksaan dependency dilakukan menggunakan Composer.
- Jumlah advisori yang ditemukan: 37 pada dua package.
- Pemeriksaan dry-run tidak mengubah dependency yang terpasang.
- Tidak dilakukan upgrade besar framework dalam tahap audit ini.
- Temuan advisori masih memerlukan evaluasi dan tindak lanjut.
- Panduan penggunaan aplikasi disusun sebagai dokumen terpisah.
- Setiap perubahan lanjutan harus diperiksa sebelum dilakukan commit dan push ke GitHub.