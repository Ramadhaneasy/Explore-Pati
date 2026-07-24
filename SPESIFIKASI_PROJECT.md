# Spesifikasi Project Explore Pati

## Identitas Project

Nama website: Explore Pati  
Jenis project: Tugas akhir atau UAS  
Teknologi: Laravel, MySQL, Blade, CSS, JavaScript  
Target pengguna: wisatawan lokal Pati, wisatawan luar Pati, dan masyarakat umum  
Tujuan: informasi wisata, direktori destinasi, dan rekomendasi rute wisata

## Role Pengguna

1. Guest
   - Melihat beranda.
   - Melihat direktori destinasi.
   - Mencari dan memfilter destinasi.
   - Melihat detail wisata.
   - Melihat galeri.
   - Melihat kuliner khas Pati.
   - Melihat rekomendasi rute.
   - Mengirim pesan kontak dengan email valid.

2. User terdaftar
   - Login dan register.
   - Mengakses dashboard user.
   - Mengedit profil.
   - Menyimpan destinasi favorit.
   - Menghapus favorit.
   - Mengirim rating dan review.
   - Melihat riwayat aktivitas.

3. Admin
   - Login melalui halaman khusus admin.
   - Melihat dashboard statistik.
   - CRUD kategori.
   - CRUD destinasi.
   - Upload foto utama destinasi.
   - CRUD galeri.
   - Mengelola data user non-privasi.
   - Moderasi review.
   - Membaca dan membalas pesan kontak.
   - Export data ke file Excel sederhana.

## Halaman Publik

- Beranda
- Destinasi
- Detail Wisata
- Galeri
- Kuliner Khas Pati
- Rekomendasi Rute Wisata
- Tentang
- Kontak
- Login User
- Register User
- Lupa Password

## Halaman User

- Dashboard User
- Profil
- Favorit
- Riwayat Aktivitas

## Halaman Admin

- Login Admin
- Dashboard Admin
- Kelola Destinasi
- Kelola Kategori
- Kelola Galeri
- Kelola User
- Moderasi Review
- Kelola Pesan

## Database Utama

- users
- categories
- destinations
- galleries
- reviews
- favorites
- contact_messages
- activities

## Akun Default

Admin: admin@explorepati.test  
Password: password

User: user@explorepati.test  
Password: password

## Catatan Teknis

Project tidak menyertakan folder vendor karena folder tersebut harus dibuat lewat Composer. Jalankan `composer install` setelah project diekstrak. Setelah itu jalankan migration dan seeder agar database terisi data awal.
