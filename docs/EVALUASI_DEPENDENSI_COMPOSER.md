# EVALUASI DEPENDENSI COMPOSER STOCKIFY10

**Tanggal Evaluasi:** 21 Desember 2026  
**Proyek:** Stockify10 – Inventory Management System  
**Branch:** develop

## 1. Tujuan Evaluasi

Evaluasi ini dilakukan untuk mengetahui kondisi dependensi proyek Stockify10, mengidentifikasi advisory keamanan yang dilaporkan Composer, dan menentukan tindak lanjut tanpa mengganggu kestabilan aplikasi.

## 2. Kondisi Dependensi Saat Evaluasi

| Komponen | Versi |
|---|---|
| Laravel Framework | 10.50.5 |
| Nesbot Carbon | 2.73.0 |

## 3. Hasil Composer Audit

Berdasarkan hasil pemeriksaan `composer audit --locked`, ditemukan 37 security vulnerability advisories pada 2 paket:

| Paket | Jumlah Advisory |
|---|---:|
| laravel/framework | 35 |
| nesbot/carbon | 2 |
| **Total** | **37** |

Rincian hasil pemeriksaan tersedia pada file `composer-audit-detail.txt` di direktori utama proyek.

Temuan tersebut menunjukkan bahwa versi dependensi yang digunakan memiliki advisory keamanan yang perlu ditindaklanjuti. Hasil audit tidak dengan sendirinya membuktikan bahwa aplikasi sedang mengalami eksploitasi.

## 4. Evaluasi Kompatibilitas

Pemeriksaan menunjukkan bahwa Laravel Framework 10.50.5 mensyaratkan Nesbot Carbon versi `^2.67`.

Simulasi pembaruan Carbon ke versi 3.15.2 melalui Composer dry-run tidak dapat dilanjutkan karena persyaratan versi Carbon dari Laravel 10 tidak terpenuhi.

Dengan demikian, pembaruan Carbon secara terpisah tidak dapat dilakukan tanpa mempertimbangkan kompatibilitas dependensi lainnya.

## 5. Keputusan dan Batasan Tindak Lanjut

Untuk sementara, Stockify10 tetap menggunakan Laravel 10 sesuai keputusan menunggu arahan pembimbing sebelum menentukan peningkatan versi framework.

Selama menunggu arahan tersebut:

- Tidak melakukan upgrade Laravel ke versi mayor yang lebih baru.
- Tidak menjalankan pembaruan seluruh dependensi secara massal.
- Tidak mengubah `composer.json` maupun `composer.lock`.
- Mempertahankan kondisi aplikasi yang sudah berjalan dan telah diuji.
- Menyimpan hasil Composer Audit sebagai bahan evaluasi dan konsultasi dengan pembimbing.

## 6. Kesimpulan

Evaluasi Composer telah mengidentifikasi 37 advisory pada Laravel Framework dan Nesbot Carbon. Pemeriksaan kompatibilitas juga menunjukkan adanya batasan pembaruan Carbon karena persyaratan versi dari Laravel 10.

Evaluasi ini merupakan dokumentasi temuan dan keputusan sementara, bukan pernyataan bahwa seluruh advisory telah diperbaiki.

Tindak lanjut pembaruan dependensi akan ditentukan setelah memperoleh arahan pembimbing agar keamanan, kompatibilitas, dan kestabilan Stockify10 tetap menjadi pertimbangan utama.
