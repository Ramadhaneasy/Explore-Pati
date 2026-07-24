# 🛠️ Panduan Instalasi & Deployment - Explore Pati

Dokumen ini berisi panduan teknis langkah demi langkah (*step-by-step installation guide*) untuk menginstal, mengonfigurasi, dan menjalankan aplikasi **Explore Pati** pada lingkungan lokal (*Local Development*) menggunakan XAMPP, PHP 8.2+, Composer, dan MySQL.

---

## 📋 1. Persyaratan Sistem & Lingkungan (Prerequisites)

Sebelum melakukan instalasi, pastikan perangkat Anda telah terpasang perangkat lunak berikut:

* 🟢 **XAMPP** (dengan versi PHP 8.2.0 atau lebih baru).
* 📦 **Composer** (versi 2.5+).
* 🗄️ **MySQL / MariaDB Database Engine** (aktif melalui XAMPP Control Panel).
* 💻 **Visual Studio Code** atau Code Editor pilihan Anda.
* 🌐 **Browser Modern** (Google Chrome, Microsoft Edge, Firefox, Brave).

---

## 🚀 2. Langkah-Langkah Instalasi Lokal

### Langkah 1: Ekstrak atau Clone Repositori
Ekstrak folder project atau letakkan folder kerja Anda pada direktori pengembangan, misalnya:
```text
C:\xampp\htdocs\explore-pati
```
atau di folder kerja dokumen Anda.

### Langkah 2: Persiapan Database MySQL
1. Buka **XAMPP Control Panel**.
2. Start service **Apache** dan **MySQL**.
3. Akses **phpMyAdmin** melalui peramban (`http://localhost/phpmyadmin`).
4. Buat database baru dengan nama:
   ```sql
   explore_pati
   ```

### Langkah 3: Eksekusi Perintah Terminal (Setup Automated)
Buka terminal (PowerShell / Command Prompt / Git Bash) pada folder root project, lalu jalankan perintah berikut secara berurutan:

```bash
# 1. Install seluruh library & dependensi Laravel
composer install

# 2. Salin file konfigurasi environment
copy .env.example .env

# 3. Generate Encryption Key aplikasi
php artisan key:generate

# 4. Jalankan migrasi tabel database sekaligus seeder data awal
php artisan migrate:fresh --seed

# 5. Buat symbolic link untuk folder storage (Upload foto)
php artisan storage:link

# 6. Jalankan server lokal Laravel
php artisan serve
```

### Langkah 4: Akses Aplikasi di Browser
Buka peramban dan akses alamat lokal berikut:
👉 **`http://127.0.0.1:8000`**

---

## 🔑 3. Kredensial Pengujian (Demo Accounts)

Sistem dilengkapi dengan *Data Seeder* otomatis untuk menguji seluruh fitur platform:

### 🛡️ Administrator Panel
- **URL Admin Login**: `http://127.0.0.1:8000/admin/login`
- **Email**: `admin@explorepati.test`
- **Password**: `password`

### 👤 User Pengunjung (Member)
- **URL User Login**: `http://127.0.0.1:8000/login`
- **Email**: `user@explorepati.test`
- **Password**: `password`

---

## 💡 4. Troubleshooting & Solusi Kendala Populer

> [!TIP]
> Berikut adalah solusi untuk beberapa masalah umum saat menjalankan aplikasi di lingkungan lokal Windows:

### 🔴 Problem A: `Failed to listen on 127.0.0.1:8000 (reason: ?)`
* **Penyebab**: Windows Socket saringan variabel lingkungan sistem.
* **Solusi**: Pastikan file `server.php` tersedia di root direktori project, dan `AppServiceProvider.php` telah mengonfigurasi `ServeCommand::$passthroughVariables` untuk sistem Windows.

### 🖼️ Problem B: Gambar Destinasi / Galeri Tidak Muncul (Broken Image)
* **Penyebab**: Shortcut `storage` belum terhubung ke `storage/app/public`.
* **Solusi**: Jalankan perintah perbaikan berikut di terminal:
  ```bash
  php artisan storage:link
  ```

### 🔄 Problem C: Reset Database ke Data Awal
* **Solusi**: Jalankan peremajaan database lengkap dengan:
  ```bash
  php artisan migrate:fresh --seed
  ```

### 📧 Problem D: Pengiriman Email Balasan Pesan Kontak
* Secara bawaan, email menggunakan pengirim simulasi (`MAIL_MAILER=log`). Log balasan email dapat Anda periksa di file:
  `storage/logs/laravel.log`.

---

## 🎓 5. Panduan Presentasi UAS / Final Showcase

Saat mempresentasikan aplikasi ini di hadapan penguji / dosen:
1. **Arsitektur Model-View-Controller (MVC)**: Jelaskan bahwa `Model` mengelola struktur data Eloquent, `View` dibangun menggunakan Blade Templating dengan Tailwind/Vanilla CSS, dan `Controller` mengatur logika alur bisnis.
2. **Sistem Moderasi Review**: Jelaskan bahwa setiap ulasan dari pengguna tidak langsung tampil secara bebas ke publik, melainkan harus melewati tahap moderasi (*Approve/Reject*) oleh Administrator demi menjaga kualitas konten.
3. **Proteksi Keamanan**: Demokan proteksi halaman dashboard admin dan user di mana akses tanpa login akan otomatis di-redirect oleh middleware autentikasi (`auth` & `admin`).
