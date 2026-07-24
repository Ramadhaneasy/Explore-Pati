<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Masuk Explore Pati')</title>
  
  <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
@include('partials.alerts')

<div class="auth-layout">
  <section class="auth-visual">
    <a href="{{ route('home') }}" class="brand" style="margin-bottom: 24px;">
      <span class="brand-icon">🗺️</span>
      <span>Explore</span> <b>Pati</b>
    </a>
    <h1>Temukan & Simpan Destinasi Impian di Pati</h1>
    <p>Bergabunglah bersama pengguna lainnya untuk menyimpan tempat favorit, memberikan rating ulasan wisata, dan mengatur rencana perjalanan Anda.</p>
    <img src="{{ asset('assets/images/hero-pati.jpg') }}" alt="Explore Pati" loading="eager">
  </section>
  
  @yield('content')
</div>

<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
