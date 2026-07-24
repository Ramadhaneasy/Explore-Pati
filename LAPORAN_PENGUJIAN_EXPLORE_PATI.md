# LAPORAN PENGUJIAN SISTEM EXPLORE PATI

## 1. Identitas Sistem

Nama Sistem  : Explore Pati  
Framework    : Laravel 11.54.0  
Database     : MySQL  
PHP Version  : PHP 8.2.12  
Composer     : Composer 2.9.4  
Lingkungan   : Localhost dengan XAMPP  

## 2. Tujuan Pengujian

Pengujian dilakukan untuk memastikan sistem Explore Pati dapat berjalan sebagai aplikasi full stack berbasis Laravel dan MySQL. Pengujian mencakup pemeriksaan environment, migration database, route, syntax PHP, response halaman public, proteksi halaman login, serta unit dan feature test dasar.

## 3. Hasil Pengujian Environment

PHP berhasil terbaca dengan versi 8.2.12.  
Composer berhasil terbaca dengan versi 2.9.4.  
Laravel berhasil terbaca dengan versi 11.54.0.  
Aplikasi berada pada environment local dengan debug mode aktif.  

## 4. Hasil Pengujian Database

Seluruh migration berhasil dijalankan. Tabel yang terbentuk meliputi:

1. users
2. cache
3. jobs
4. categories
5. destinations
6. galleries
7. reviews
8. favorites
9. contact_messages
10. activities

Data awal juga berhasil tersedia di database, meliputi user, kategori, destinasi, galeri, review, favorit, pesan, dan aktivitas.

## 5. Hasil Pengujian Route

Sistem memiliki 62 route aktif. Route mencakup halaman public, autentikasi user, autentikasi admin, dashboard user, dashboard admin, CRUD kategori, CRUD destinasi, CRUD galeri, kelola user, moderasi review, pesan kontak, export data, favorit, review, profil, dan reset password.

## 6. Hasil Pengujian Syntax PHP

Seluruh file PHP pada folder app, routes, dan database berhasil diperiksa menggunakan perintah php -l. Tidak ditemukan syntax error pada controller, model, middleware, migration, seeder, maupun file route.

## 7. Hasil Pengujian Halaman Public

Seluruh halaman public berhasil memberikan response 200 OK, yaitu:

1. Beranda
2. Destinasi
3. Galeri
4. Kuliner
5. Rekomendasi Rute
6. Tentang
7. Kontak
8. Login
9. Register
10. Login Admin
11. CSS
12. JavaScript
13. Favicon

## 8. Hasil Pengujian Halaman Terproteksi

Halaman user dan admin yang membutuhkan login berhasil memberikan response 302 saat diakses tanpa sesi login. Hal ini menunjukkan middleware autentikasi bekerja dengan benar.

Halaman yang diuji:

1. Dashboard user
2. Favorit
3. Profil
4. Riwayat aktivitas
5. Dashboard admin
6. Kategori admin
7. Destinasi admin
8. Galeri admin
9. User admin
10. Review admin
11. Pesan admin

## 9. Hasil PHPUnit

Pengujian dengan php artisan test berhasil dijalankan.

Hasil:
- Tests: 3 passed
- Assertions: 22 assertions
- Duration: 0.90s

File test yang digunakan:
1. tests/Unit/BasicUnitTest.php
2. tests/Feature/PublicRouteTest.php

## 10. Kesimpulan Pengujian

Berdasarkan hasil pengujian, sistem Explore Pati telah berjalan dengan baik pada lingkungan lokal. Sistem telah memenuhi fungsi dasar sebagai aplikasi full stack karena memiliki frontend dinamis, backend Laravel, database MySQL, autentikasi user dan admin, CRUD admin, proteksi route, serta pengujian dasar yang berhasil.

Project dinyatakan siap untuk tahap finalisasi UAS, yaitu penyusunan ERD, DFD, flow sistem, script presentasi, dan dokumentasi instalasi.
