<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title', 'Explore Pati - Portal Wisata & Kuliner Pati')</title>

  <meta name="description" content="Explore Pati adalah website informasi wisata, direktori destinasi, kuliner, galeri, dan rekomendasi rute wisata di Kabupaten Pati.">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}">

  <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

  @stack('styles')
</head>
<body>

<header class="site-header">
  <div class="container nav-wrap">
    <a href="{{ route('home') }}" class="brand">
      <span class="brand-icon">🗺️</span>
      <span>Explore</span> <b>Pati</b>
    </a>

    <button class="mobile-toggle" type="button" aria-label="Buka navigasi" data-menu-toggle>
      ☰
    </button>

    <nav class="nav-links" data-nav-menu>
      <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
        Home
      </a>

      <a class="nav-link {{ request()->routeIs('destinations.*') ? 'active' : '' }}" href="{{ route('destinations.index') }}">
        Destinasi
      </a>

      <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">
        Galeri
      </a>

      <a class="nav-link {{ request()->routeIs('culinary') ? 'active' : '' }}" href="{{ route('culinary') }}">
        Kuliner
      </a>

      <a class="nav-link {{ request()->routeIs('routes.recommendation') ? 'active' : '' }}" href="{{ route('routes.recommendation') }}">
        Rute
      </a>

      <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
        Tentang
      </a>

      <a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.create') }}">
        Kontak
      </a>

      @auth
        @if(auth()->user()->role === 'user')
          <a class="nav-link {{ request()->routeIs('favorites.*') ? 'active' : '' }}" href="{{ route('favorites.index') }}">
            Favorit
          </a>

          <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
            Profil
          </a>

          <a class="nav-login" href="{{ route('dashboard') }}">
            Dashboard
          </a>
        @else
          <a class="nav-login" href="{{ route('admin.dashboard') }}">
            Panel Admin
          </a>
        @endif
      @else
        <a class="nav-login" href="{{ route('login') }}">
          Masuk
        </a>
      @endauth
    </nav>
  </div>
</header>

@include('partials.alerts')

<main>
  @yield('content')
</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <a href="{{ route('home') }}" class="brand footer-brand">
        <span class="brand-icon">🗺️</span>
        <span>Explore</span> <b style="color: #10B981;">Pati</b>
      </a>

      <p style="margin-top: 14px;">
        Portal inspirasi wisata Kabupaten Pati untuk membantu pengunjung menemukan destinasi alam, kuliner khas, galeri foto, dan rute perjalanan terbaik.
      </p>
    </div>

    <div>
      <h4>Jelajah</h4>
      <p><a href="{{ route('destinations.index') }}">Direktori Destinasi</a></p>
      <p><a href="{{ route('gallery') }}">Galeri Wisata</a></p>
      <p><a href="{{ route('culinary') }}">Wisata Kuliner</a></p>
      <p><a href="{{ route('routes.recommendation') }}">Rekomendasi Rute</a></p>
    </div>

    <div>
      <h4>Kategori Utama</h4>
      <p><a href="{{ route('destinations.index', ['category' => 'alam']) }}">Wisata Alam</a></p>
      <p><a href="{{ route('destinations.index', ['category' => 'pantai']) }}">Wisata Pantai</a></p>
      <p><a href="{{ route('destinations.index', ['category' => 'religi']) }}">Wisata Religi</a></p>
      <p><a href="{{ route('destinations.index', ['category' => 'kuliner']) }}">Kuliner Khas</a></p>
    </div>

    <div>
      <h4>Informasi & Kontak</h4>
      <p>📍 Kabupaten Pati, Jawa Tengah</p>
      <p>✉️ admin@explorepati.test</p>
      <p>🎓 Project UAS Web Application</p>
    </div>
  </div>

  <div class="footer-bottom">
    © {{ date('Y') }} <b>Explore Pati</b>. Portal Informasi Wisata Full Stack berbasis Laravel.
  </div>
</footer>

<script src="{{ asset('assets/js/main.js') }}"></script>

@stack('scripts')
</body>
</html>