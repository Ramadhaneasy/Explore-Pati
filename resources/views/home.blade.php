@extends('layouts.app')
@section('title', 'Explore Pati - Jelajahi Keindahan Wisata & Kuliner Pati')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">🌿 Pesona Pati & Destinasi Lokal</span>
      <h1>Nikmati Wisata Alam, Pantai & Kuliner Authentic Pati.</h1>
      <p>Explore Pati hadir memberikan panduan direktori destinasi terlengkap, peta rute wisata terpadu, rekomendasi kuliner lokal, serta fitur penyimpanan favorit personal.</p>
      
      <div class="hero-actions">
        <a class="btn btn-primary" href="{{ route('destinations.index') }}">
          🔎 Temukan Destinasi
        </a>
        <a class="btn btn-soft" href="{{ route('routes.recommendation') }}">
          🗺️ Rekomendasi Rute
        </a>
      </div>

      <div class="hero-stats">
        <div>
          <b>{{ $featured->count() }}+</b>
          <span>Destinasi Unggulan</span>
        </div>
        <div>
          <b>{{ $categories->count() }}</b>
          <span>Kategori Wisata</span>
        </div>
        <div>
          <b>4.9 ⭐</b>
          <span>Rating Pengunjung</span>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <img src="{{ asset('assets/images/hero-pati.jpg') }}" alt="Panorama Keindahan Wisata Pati" loading="eager">
      <div class="floating-card float-top">
        <span>⭐</span> <b>Destinasi Populer Pati</b>
      </div>
      <div class="floating-card float-bottom">
        <span>📍</span> <b>Kabupaten Pati, Jawa Tengah</b>
      </div>
    </div>
  </div>
</section>

<!-- Category Section -->
<section class="section container">
  <div class="section-heading center">
    <span class="eyebrow">Pilihan Suasana Liburan</span>
    <h2>Kategori Wisata Favorit</h2>
    <p>Pilih kategori wisata sesuai dengan rencana perjalanan dan suasana hati Anda.</p>
  </div>

  <div class="category-grid">
    @foreach($categories as $category)
      <a class="category-card" href="{{ route('destinations.index', ['category' => $category->slug]) }}">
        <span class="category-icon">{{ $category->icon }}</span>
        <h3>{{ $category->name }}</h3>
        <p>{{ $category->description }}</p>
        <small>{{ $category->destinations_count }} Destinasi</small>
      </a>
    @endforeach
  </div>
</section>

<!-- Featured Destinations Section -->
<section class="section section-soft">
  <div class="container">
    <div class="section-heading split">
      <div>
        <span class="eyebrow">Destinasi Pilihan</span>
        <h2>Wisata Paling Sering Dikunjungi</h2>
      </div>
      <a class="btn btn-soft" href="{{ route('destinations.index') }}">Lihat Semua Destinasi ➔</a>
    </div>

    <div class="cards-grid three">
      @forelse($featured as $destination)
        @include('partials.destination-card', ['destination' => $destination])
      @empty
        <div class="empty-state">
          <div>🏞️</div>
          <h3>Belum ada destinasi unggulan</h3>
          <p>Destinasi unggulan akan ditampilkan di sini.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

<!-- Call To Action / Itinerary Band -->
<section class="section container">
  <div class="info-band">
    <div>
      <span class="eyebrow" style="background: rgba(255, 255, 255, 0.15); color: #FFFFFF; border-color: rgba(255, 255, 255, 0.3);">
        📍 Rencana Perjalanan Wisata
      </span>
      <h2>Bingung Memilih Rute Perjalanan?</h2>
      <p>Manfaatkan fitur Rekomendasi Rute Wisata: Mulai dari pagi menikmati alam sejuk, siang mencicipi Kuliner Nasi Gandul, hingga sore bersantai di spot fotografi.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('routes.recommendation') }}" style="background: #FFFFFF; color: var(--primary); font-weight: 800;">
      Lihat Itinerary Rute
    </a>
  </div>
</section>
@endsection
