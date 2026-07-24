# Panduan Instalasi Explore Pati Laravel

Project ini adalah versi full stack dari rancangan awal Explore Pati. Teknologi yang digunakan adalah Laravel, MySQL, Blade, CSS, dan JavaScript sederhana.

## 1. Kebutuhan Aplikasi

Install terlebih dahulu:

1. XAMPP dengan PHP 8.2 atau lebih baru.
2. Composer.
3. Visual Studio Code.
4. Browser modern.

## 2. Menjalankan di Lokal dengan XAMPP

1. Extract ZIP project ini.
2. Pindahkan folder ke lokasi kerja, misalnya:

```bash
C:\xampp\htdocs\explore-pati
```

3. Buka XAMPP Control Panel.
4. Jalankan **MySQL**. Jika ingin membuat database lewat phpMyAdmin, jalankan **Apache** juga. Jika database dibuat lewat command line, Apache tidak wajib karena aplikasi dijalankan memakai `php artisan serve`.
5. Buka phpMyAdmin.
6. Buat database baru dengan nama:

```sql
explore_pati
```

7. Buka folder project di VS Code.
8. Buka terminal di folder project.
9. Jalankan perintah berikut:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

10. Buka browser:

```text
http://127.0.0.1:8000
```

## 3. Akun Login Default

### Admin

```text
URL      : http://127.0.0.1:8000/admin/login
Email    : admin@explorepati.test
Password : password
```

### User

```text
URL      : http://127.0.0.1:8000/login
Email    : user@explorepati.test
Password : password
```

## 4. Catatan Penting

- Folder `vendor` tidak disertakan. Jalankan `composer install` agar Laravel terpasang.
- Jika gambar upload tidak muncul, jalankan ulang:

```bash
php artisan storage:link
```

- Jika ingin reset database:

```bash
php artisan migrate:fresh --seed
```

- Untuk membalas pesan kontak melalui email asli, ubah konfigurasi MAIL di file `.env`. Secara default email memakai `MAIL_MAILER=log`, jadi isi email tersimpan di file log Laravel.

## 5. Fitur yang Tersedia

### Pengunjung

- Beranda.
- Direktori destinasi.
- Filter kategori.
- Pencarian destinasi.
- Detail wisata.
- Galeri.
- Kuliner khas Pati.
- Rekomendasi rute wisata.
- Tentang.
- Kontak.
- Share ke WhatsApp.

### User Terdaftar

- Register dan login.
- Dashboard user.
- Edit profil.
- Simpan destinasi favorit.
- Kirim review dan rating.
- Riwayat aktivitas.
- Logout.
- Lupa password.

### Admin

- Login admin khusus.
- Dashboard statistik.
- CRUD kategori.
- CRUD destinasi.
- Upload foto utama destinasi.
- CRUD galeri.
- Kelola user non-privasi.
- Moderasi review.
- Kelola pesan kontak.
- Balas pesan kontak ke email.
- Export data ke format Excel sederhana `.xls`.

## 6. Struktur Database Utama

- `users`
- `categories`
- `destinations`
- `galleries`
- `reviews`
- `favorites`
- `contact_messages`
- `activities`

## 7. Saran Presentasi UAS

Jelaskan bahwa project ini memakai pola MVC Laravel. Model mengelola data, View menampilkan halaman, dan Controller mengatur proses bisnis. Admin bertugas mengelola data wisata. User dapat menyimpan favorit dan memberi review. Review tidak langsung tampil karena harus dimoderasi admin.
