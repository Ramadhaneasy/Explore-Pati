# 🗺️ Explore Pati - Portal Informasi & Direktori Wisata Pati

[![Laravel](https://img.shields.io/badge/Laravel-11.54.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2.12-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.style=for-the-badge)](LICENSE)
[![Status](https://img.shields.io/badge/Build-Passing-brightgreen?style=for-the-badge)]()

**Explore Pati** adalah platform web portal informasi wisata, direktori destinasi, kuliner khas, galeri interaktif, serta sistem rekomendasi rute perjalanan di Kabupaten Pati, Jawa Tengah. Aplikasi ini dibangun berbasis **Laravel 11** dengan arsitektur Full-Stack (MVC), sistem autentikasi bertingkat, dan desain antarmuka modern yang responsif.

---

## 🌟 Fitur Utama System

### 🌐 Untuk Wisatawan & Pengunjung (Guest)
* 🏔️ **Direktori Destinasi Wisata Complete**: Filter berdasarkan 7+ kategori wisata (Alam, Religi, Sejarah, Kuliner, Pantai, Rekreasi, Edukasi) dan pencarian kecamatan.
* 📍 **Detail Wisata Interaktif**: Informasi lokasi, jam operasional, harga tiket, peta lokasi, galeri foto, serta rating ulasan.
* 🗺️ **Rekomendasi Rute Perjalanan**: Paket rute itinerary harian (Pagi, Siang, Sore) untuk pengalaman eksplorasi optimal.
* 🍲 **Direktori Kuliner Khas**: Khazanah kuliner autentik Kabupaten Pati (Nasi Gandul, Soto Pati, dsb.).
* 🖼️ **Galeri Foto High-Res**: Koleksi dokumentasi keindahan alam dan budaya Pati.
* 💬 **Layanan Kontak Interaktif**: Formulir pesan langsung terintegrasi dengan penanganan log/email admin.

### 👤 Untuk User Terdaftar (Authenticated User)
* 🔑 **Autentikasi & Profil**: Pendaftaran akun, login terenkripsi, manajemen profil, dan lupa password.
* 💖 **Sistem Destinasi Favorit**: Menandai dan mengelola daftar destinasi pilihan dalam satu dashboard.
* ⭐️ **Ulasan & Rating**: Memberikan penilaian bintang dan ulasan pengalaman wisata (dengan sistem moderasi).
* 📜 **Riwayat Aktivitas**: Monitoring jejak aktivitas pengguna di dalam platform.

### 🛡️ Untuk Administrator (Admin Panel)
* 📊 **Executive Dashboard**: Ringkasan statistik jumlah destinasi, kategori, ulasan, pesan, dan user.
* ⚙️ **Modul CRUD Complete**: Manajemen penuh Data Destinasi, Kategori Wisata, Galeri Foto, dan Pengguna.
* 🛡️ **Moderasi Ulasan**: Verifikasi dan persetujuan ulasan sebelum dipublikasikan ke publik.
* 📬 **Manajemen Pesan Kontak**: Membaca dan membalas pesan pengunjung langsung via email.
* 📥 **Ekspor Data**: Ekspor laporan destinasi & rekapitulasi data dalam format Spreadsheet (`.xls`).

---

## 🛠️ Technology Stack & Architecture

| Komponen | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 11.54.0 | PHP MVC Framework dengan routing canggih & ORM Eloquent |
| **Runtime Language** | PHP 8.2.12 | Engine utama eksekusi kode server-side |
| **Database Engine** | MySQL / MariaDB | Relational Database Management System (10+ Tabel) |
| **Frontend UI** | Blade Templating | Dynamic HTML rendering dengan Reusable Components |
| **Styling & Theme** | Vanilla CSS Modern | Design system khusus, Responsive Grid, & Clean Aesthetics |
| **Interactivity** | Vanilla JS (ES6+) | Handling filter, modal, & async interactions |
| **Testing Suite** | PHPUnit 10 | Automated Unit Testing & Feature Integration Testing |

---

## 🔑 Kredensial Akun Demo (Default Credentials)

> [!IMPORTANT]
> Gunakan kredensial berikut untuk melakukan pengujian hak akses pada lingkungan lokal:

| Role | Portal Login | Email | Password |
| :--- | :--- | :--- | :--- |
| 🛡️ **Administrator** | `/admin/login` | `admin@explorepati.test` | `password` |
| 👤 **User Demo** | `/login` | `user@explorepati.test` | `password` |

---

## ⚙️ Panduan Instalasi Lokal (Quick Start)

### 1️⃣ Clone Repositori
```bash
git clone https://github.com/Ramadhaneasy/Explore-Pati.git
cd Explore-Pati
```

### 2️⃣ Install Dependensi Composer
```bash
composer install
```

### 3️⃣ Setup Environment File
```bash
cp .env.example .env
php artisan key:generate
```

### 4️⃣ Konfigurasi Database & Seeder
Pastikan database MySQL bernama `explore_pati` sudah dibuat di XAMPP/phpMyAdmin, kemudian jalankan:
```bash
php artisan migrate:fresh --seed
```

### 5️⃣ Create Storage Link & Run Server
```bash
php artisan storage:link
php artisan serve
```

Aplikasi siap diakses melalui peramban di: **`http://127.0.0.1:8000`** 🚀

---

## 🧪 Status Pengujian Sistem (Test Coverage)

Sistem Explore Pati telah melalui pengujian menyeluruh:
- 📑 **62 Active Routes**: Terverifikasi publik, user, dan admin.
- ⚡ **Syntax Checking**: 100% Bebas syntax error (`php -l`).
- 🟢 **Public HTTP Response**: Status `200 OK` pada seluruh halaman publik.
- 🔒 **Security Middleware**: Status `302 Redirect` pada halaman terproteksi tanpa sesi login.
- ✅ **PHPUnit Automated Tests**: 3 Passed (22 Assertions).

---

## 📝 Lisensi & Hak Cipta

Project ini dikembangkan sebagai bagian dari Tugas Akhir / UAS Pemrograman Web Full-Stack.
Dipublikasikan di bawah lisensi [MIT License](LICENSE).

© 2026 **Explore Pati Team**. All Rights Reserved.
