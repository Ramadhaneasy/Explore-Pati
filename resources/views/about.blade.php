@extends('layouts.app')
@section('title', 'Tentang Project - Explore Pati')

@section('content')
<section class="page-hero">
  <div class="container center">
    <span class="eyebrow">ℹ️ Tentang Platform</span>
    <h1>Explore Pati - Portal Direktori Wisata Digital</h1>
    <p>Platform informasi dan direktori tempat wisata Kabupaten Pati berbasis Laravel & MySQL yang dirancang modern, responsif, dan kaya fitur.</p>
  </div>
</section>

<section class="section container about-grid">
  <div class="content-card">
    <h2>Misi & Tujuan Utama</h2>
    <p style="font-size: 16px; line-height: 1.8;">Explore Pati bertujuan menjadi media informasi wisata lokal terpercaya bagi masyarakat umum maupun wisatawan dari luar Kabupaten Pati. Dengan platform ini, wisatawan dapat menjelajahi objek wisata alam, pesisir pantai, situs sejarah spiritual, serta wisata kuliner khas dengan lebih terarah.</p>
    
    <div class="facility-grid" style="margin-top: 28px;">
      <div>
        <b>⚡ Arsitektur MVC</b>
        <span>Laravel 11 & MySQL</span>
      </div>
      <div>
        <b>🔒 Keamanan Auth</b>
        <span>Bcrypt & Middleware</span>
      </div>
      <div>
        <b>📊 Admin Panel</b>
        <span>CRUD & Export XLS</span>
      </div>
    </div>
  </div>

  <div class="side-stack">
    <div class="content-card">
      <h3>🏛️ Direktori Lengkap</h3>
      <p style="color: var(--slate-muted); font-size: 14px;">Setiap lokasi wisata dilengkapi foto resolusi tinggi, peta alamat, deskripsi singkat, kategori, serta ulasan pengunjung.</p>
    </div>

    <div class="content-card">
      <h3>⭐ Moderasi Reviews</h3>
      <p style="color: var(--slate-muted); font-size: 14px;">Fitur ulasan pengunjung yang dimoderasi oleh admin untuk menjaga relevansi dan kualitas ulasan.</p>
    </div>

    <div class="content-card">
      <h3>📱 Responsif & Modern</h3>
      <p style="color: var(--slate-muted); font-size: 14px;">Optimasi antarmuka yang nyaman diakses melalui perangkat desktop, tablet, maupun smartphone.</p>
    </div>
  </div>
</section>
@endsection
