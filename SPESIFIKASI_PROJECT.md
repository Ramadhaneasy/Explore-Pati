# 📋 Dokumen Spesifikasi Project - Explore Pati

Dokumen ini berisi spesifikasi kebutuhan fungsional, arsitektur data, pembagian hak akses (*Role-Based Access Control*), rincian halaman, dan standar teknis aplikasi web **Explore Pati**.

---

## 📌 1. Identitas Project

| Parameter | Spesifikasi |
| :--- | :--- |
| **Nama Aplikasi** | **Explore Pati** (Portal Wisata & Kuliner Kabupaten Pati) |
| **Kategori Project** | Aplikasi Web Full-Stack (Tugas Akhir / UAS Pemrograman Web) |
| **Target User** | Wisatawan Lokal Pati, Wisatawan Luar Daerah, & masyarakat Umum |
| **Tujuan Utama** | Meningkatkan daya tarik pariwisata Pati melalui direktori wisata interaktif |
| **Framework Core** | Laravel 11.54.0 (PHP 8.2.12) |
| **Database Engine** | MySQL / MariaDB (Relational Architecture) |

---

## 👥 2. Matriks Hak Akses (Role-Based Access Control / RBAC)

Sistem membagi pengguna ke dalam 3 tingkatan hak akses:

```mermaid
graph TD
    UserAccess[Pengunjung Website] --> Guest[1. Guest / Umum]
    UserAccess --> AuthUser[2. User Terdaftar]
    UserAccess --> Admin[3. Administrator Panel]
```

### 1️⃣ Guest (Pengunjung Umum)
- 👁️ **Akses Beranda**: Banner hero, destinasi populer, kuliner khas, & statistik.
- 🔍 **Eksplorasi Destinasi**: Filter kategori (Alam, Religi, Kuliner, Pantai, Rekreasi, Sejarah, Edukasi) dan pencarian kecamatan.
- 📍 **Detail Wisata**: Informasi detail lokasi, deskripsi, harga tiket, jam operasional, galeri foto, dan ulasan publik.
- 🗺️ **Rekomendasi Rute**: Membaca itinerary rute eksplorasi harian (Pagi, Siang, Sore).
- 🍲 **Kuliner Khas**: Membaca direktori kuliner autentik Kabupaten Pati.
- 🖼️ **Galeri Foto**: Melihat dokumentasi keindahan visual pariwisata Pati.
- ✉️ **Formulir Kontak**: Kirim pesan pertanyaan/saran ke pengelola platform.

### 2️⃣ User Terdaftar (Authenticated Member)
- 🔓 **Seluruh Hak Akses Guest**.
- 🔑 **Autentikasi Mandiri**: Registrasi akun baru, login, logout, & lupa password.
- 📊 **User Dashboard**: Overview aktivitas personal dan statistik favorit.
- 💖 **Manajemen Favorit**: Menyimpan destinasi impian & menghapus dari daftar favorit.
- ⭐️ **Submit Ulasan & Rating**: Memberikan penilaian bintang (1-5) dan review pengalaman wisata.
- 📜 **Riwayat Aktivitas**: Meninjau catatan aktivitas interaksi pada platform.
- 👤 **Manajemen Profil**: Mengubah nama, foto profil, dan kata sandi.

### 3️⃣ Administrator (System Admin)
- 🛡️ **Portal Admin Khusus**: Login via `/admin/login` dengan enkripsi middleware.
- 📈 **Executive Dashboard**: Ringkasan jumlah destinasi, kategori, ulasan, pesan, & total user.
- ⚙️ **CRUD Destinasi**: Tambah, ubah, hapus, & upload foto utama destinasi wisata.
- 🗂️ **CRUD Kategori**: Kelola nama, deskripsi, dan ikon kategori wisata.
- 🖼️ **CRUD Galeri**: Manajemen foto galeri dan relasi ke destinasi terkait.
- 👥 **Kelola Data User**: Monitoring daftar pengguna terdaftar dan histori akun.
- 🛡️ **Moderasi Review**: Verifikasi, persetujuan (*Approve*), atau penolakan (*Reject*) ulasan user.
- 📬 **Kelola Pesan Kontak**: Membaca pesan masuk dan mengirimkan balasan langsung ke email pengirim.
- 📥 **Export Data**: Ekspor laporan lengkap data destinasi & statistik ke format `.xls`.

---

## 🗺️ 3. Peta Halaman System (Site Map)

### 🌐 Halaman Publik (Public Pages)
1. `/` (Beranda Utam)
2. `/destinasi` (Direktori Destinasi Wisata)
3. `/destinasi/{slug}` (Detail Destinasi Wisata)
4. `/galeri` (Galeri Foto Pariwisata)
5. `/kuliner` (Kuliner Khas Pati)
6. `/rute` (Rekomendasi Rute Wisata)
7. `/tentang` (Tentang Kabupaten Pati & Platform)
8. `/kontak` (Formulir Hubungi Kami)
9. `/login` (Form Login User)
10. `/register` (Form Pendaftaran User)
11. `/forgot-password` (Lupa Password)

### 👤 Halaman User (Member Dashboard)
1. `/user/dashboard` (Overview User)
2. `/user/profile` (Pengaturan Akun & Profil)
3. `/user/favorites` (Daftar Destinasi Favorit)
4. `/user/activities` (Log Riwayat Aktivitas)

### 🛡️ Halaman Admin (Admin Management Panel)
1. `/admin/login` (Login Panel Administrator)
2. `/admin/dashboard` (Statistik & Grafik Overview)
3. `/admin/destinations` (CRUD Master Destinasi)
4. `/admin/categories` (CRUD Master Kategori)
5. `/admin/galleries` (CRUD Master Galeri)
6. `/admin/users` (Manajemen Pengguna)
7. `/admin/reviews` (Moderasi Rating & Ulasan)
8. `/admin/messages` (Kelola Pesan & Balasan Email)

---

## 🗄️ 4. Struktur Database & Schema

Relasi antartabel dirancang menggunakan standar *Foreign Key Constraints*:

| Nama Tabel | Fungsi Utama | Key Attributes |
| :--- | :--- | :--- |
| `users` | Penyimpanan akun User & Admin | `id`, `name`, `email`, `role`, `password` |
| `categories` | Master kategori destinasi wisata | `id`, `name`, `slug`, `description`, `icon` |
| `destinations` | Data utama objek wisata Pati | `id`, `category_id`, `name`, `slug`, `location`, `price`, `rating` |
| `galleries` | Koleksi dokumentasi foto wisata | `id`, `destination_id`, `image_path`, `caption` |
| `reviews` | Ulasan & penilaian bintang dari user | `id`, `user_id`, `destination_id`, `rating`, `comment`, `is_approved` |
| `favorites` | Relasi penandaan wisata favorit user | `id`, `user_id`, `destination_id` |
| `contact_messages` | Pesan masukan/pertanyaan publik | `id`, `name`, `email`, `subject`, `message`, `replied_at` |
| `activities` | Catatan audit trail aktivitas user | `id`, `user_id`, `activity_type`, `description` |

---

## 🔐 5. Aspek Keamanan & Standardisasi

* 🔒 **CSRF Protection**: Seluruh formulir menggunakan `@csrf` token guard.
* 🔑 **Password Hashing**: Menggunakan enkripsi algoritma BCRYPT bawaan Laravel.
* 🛡️ **Middleware Authorization**: Pemisahan tegas antara middleware `auth` (User) dan `admin` (Administrator).
* 🧼 **Input Sanitization**: Validasi request ketat pada Controller untuk mencegah SQL Injection & XSS Attack.
