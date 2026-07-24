# Explore Pati 🗺️

**Explore Pati** adalah aplikasi web portal informasi wisata, direktori destinasi, kuliner khas, galeri foto, dan rekomendasi rute perjalanan di Kabupaten Pati, Jawa Tengah. Aplikasi ini dibangun berbasis Laravel 11.

## 🚀 Fitur Utama

- **Direktori Destinasi Wisata**: Filter berdasarkan kategori (Alam, Pantai, Religi, Kuliner, Rekreasi, Sejarah, Edukasi) dan pencarian kecamatan.
- **Rekomendasi Rute Wisata**: Fitur alur perjalanan wisata harian (Pagi, Siang, Sore).
- **Wisata Kuliner Khas**: Daftar kuliner khas Pati seperti Nasi Gandul, Soto Pati, dsb.
- **Galeri Foto**: Koleksi foto keindahan wisata Kabupaten Pati.
- **User Dashboard & Favorit**: Pengguna dapat menandai destinasi favorit dan melihat riwayat aktivitas.
- **Admin Management Panel**: Dashboard admin lengkap untuk mengelola destinasi, kategori, galeri, ulasan (review), pesan kontak, serta ekspor data.

## 🛠️ Teknologi & Stack

- **Framework**: Laravel 11 (PHP 8.2+)
- **Database**: MySQL
- **Frontend**: Blade Templating, Vanilla CSS (Modern Design System), Vanilla JS

## 🔑 Kredensial Akun Demo (Local Development)

- **Admin Panel**: `admin@explorepati.test` | Password: `password`
- **User Demo**: `user@explorepati.test` | Password: `password`

## ⚙️ Panduan Instalasi Lokal

1. Clone repositori ini:
   ```bash
   git clone https://github.com/Ramadhaneasy/Explore-Pati.git
   cd Explore-Pati
   ```

2. Install dependensi composer:
   ```bash
   composer install
   ```

3. Salin file environment:
   ```bash
   cp .env.example .env
   ```

4. Generate app key:
   ```bash
   php artisan key:generate
   ```

5. Konfigurasi database di `.env` dan jalankan migrasi beserta seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. Link storage publik:
   ```bash
   php artisan storage:link
   ```

7. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
