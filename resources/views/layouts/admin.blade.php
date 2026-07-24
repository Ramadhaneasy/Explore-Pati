<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Panel - Explore Pati')</title>

  <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="admin-body">

<aside class="admin-sidebar">
  <a href="{{ route('admin.dashboard') }}" class="brand admin-brand" style="color: #FFFFFF;">
    <span class="brand-icon">🗺️</span>
    <span>Explore</span> <b style="color: #10B981;">Pati</b>
  </a>

  <div class="admin-menu-title">Menu Utama</div>
  <a class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
    📊 Dashboard
  </a>
  <a class="admin-link {{ request()->routeIs('admin.destinasi.*') ? 'active' : '' }}" href="{{ route('admin.destinasi.index') }}">
    📍 Destinasi
  </a>
  <a class="admin-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
    🏷️ Kategori
  </a>
  <a class="admin-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">
    🖼️ Galeri Foto
  </a>
  <a class="admin-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
    👥 Kelola User
  </a>
  <a class="admin-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
    ⭐ Review Moderasi <small style="background: rgba(239, 68, 68, 0.2); color: #EF4444; font-weight: 800;">{{ \App\Models\Review::where('status','pending')->count() }}</small>
  </a>
  <a class="admin-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">
    ✉️ Pesan Kontak <small style="background: rgba(16, 185, 129, 0.2); color: #10B981; font-weight: 800;">{{ \App\Models\ContactMessage::where('status','new')->count() }}</small>
  </a>

  <div class="admin-menu-title">Tautan Akses</div>
  <a class="admin-link" href="{{ route('home') }}" target="_blank">
    🌐 Lihat Website Publik
  </a>
  
  <form method="POST" action="{{ route('admin.logout') }}">
    @csrf 
    <button class="admin-link logout-link" type="submit">
      🚪 Log Keluar
    </button>
  </form>

  <div class="admin-side-card" style="background: rgba(255, 255, 255, 0.05); color: #94A3B8; border: 1px solid rgba(255, 255, 255, 0.1);">
    <b style="color: #FFFFFF;">System Admin Active</b>
    <p style="margin: 6px 0 0; font-size: 12px;">Kelola platform Explore Pati dengan kontrol terpusat.</p>
  </div>
</aside>

<main class="admin-main">
  <div class="admin-topbar">
    <div>
      <h1>@yield('page-title', 'Dashboard Monitoring')</h1>
      <p class="small-muted" style="margin: 4px 0 0;">Panel pengelolaan sistem & konten Explore Pati</p>
    </div>
    
    <div class="admin-profile">
      <span>⚙️</span>
      <div>
        <b>{{ auth()->user()->name }}</b>
        <small>Administrator System</small>
      </div>
    </div>
  </div>

  @include('partials.alerts')
  @yield('content')
</main>

<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
