@extends('layouts.app')
@section('title', $destination->name.' - Detail Wisata Pati')

@section('content')
<section class="detail-hero">
  <div class="container">
    <a href="{{ route('destinations.index') }}" class="back-link">
      ← Kembali ke Katalog Destinasi
    </a>

    <div class="detail-grid">
      <div>
        <span class="pill {{ $destination->category?->slug }}">{{ $destination->category?->name }}</span>
        <h1 style="margin-top: 12px;">{{ $destination->name }}</h1>
        <p class="lead">{{ $destination->short_description }}</p>
        
        <div class="detail-meta">
          <span>📍 {{ $destination->address }}</span>
          <span>🏛️ Kec. {{ $destination->district }}</span>
          <span>⭐ {{ $destination->rating_average ?: '4.8' }} ({{ $destination->rating_count }} Ulasan)</span>
        </div>

        <div class="hero-actions" style="margin-top: 24px;">
          @auth
            @if(auth()->user()->role === 'user')
              @if($destination->is_favorited)
                <form method="POST" action="{{ route('favorites.destroy', $destination) }}">
                  @csrf @method('DELETE')
                  <button class="btn btn-danger" type="submit">❤️ Hapus dari Favorit</button>
                </form>
              @else
                <form method="POST" action="{{ route('favorites.store', $destination) }}">
                  @csrf
                  <button class="btn btn-primary" type="submit">♡ Simpan ke Favorit</button>
                </form>
              @endif
            @endif
          @else
            <a class="btn btn-primary" href="{{ route('login') }}">♡ Login untuk Menyimpan</a>
          @endauth

          <a class="btn btn-soft" target="_blank" href="https://wa.me/?text={{ urlencode('Lihat destinasi '.$destination->name.' di Explore Pati: '.route('destinations.show', $destination)) }}">
            📲 Bagikan via WhatsApp
          </a>
        </div>
      </div>

      <div class="detail-main-image">
        <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}">
      </div>
    </div>
  </div>
</section>

<section class="section container">
  <div class="detail-content-grid">
    <div class="content-card article-card">
      <h2>Tentang {{ $destination->name }}</h2>
      <p style="font-size: 16px; line-height: 1.8;">{{ $destination->description }}</p>
      
      <div class="facility-grid">
        <div>
          <b>📍 Kecamatan</b>
          <span>{{ $destination->district }}</span>
        </div>
        <div>
          <b>⭐ Nilai Rating</b>
          <span>{{ $destination->rating_average ?: '4.8' }} dari {{ $destination->rating_count }} review</span>
        </div>
        <div>
          <b>✅ Status Akses</b>
          <span>Publik Terbuka</span>
        </div>
      </div>
    </div>

    <div class="side-stack">
      <div class="content-card">
        <h3>Informasi Lokasi</h3>
        <div class="info-list">
          <span>Alamat</span>
          <b>{{ $destination->address }}</b>
        </div>
        <div class="info-list">
          <span>Wilayah</span>
          <b>{{ $destination->district }}, Pati</b>
        </div>
        <div class="info-list">
          <span>Kategori</span>
          <b>{{ $destination->category?->name }}</b>
        </div>
      </div>

      <div class="info-band" style="padding: 24px;">
        <div>
          <h3 style="color: #fff; margin: 0 0 6px; font-size: 18px;">Butuh Petunjuk Rute?</h3>
          <p style="font-size: 13px;">Gunakan panduan itinerary rute perjalanan untuk menghemat waktu liburan Anda.</p>
        </div>
      </div>
    </div>
  </div>
</section>

@if($destination->galleries->count())
<section class="section section-soft">
  <div class="container">
    <div class="section-heading split">
      <div>
        <span class="eyebrow">Galeri Dokumentasi</span>
        <h2>Koleksi Foto {{ $destination->name }}</h2>
      </div>
    </div>

    <div class="gallery-grid">
      @foreach($destination->galleries as $gallery)
        <figure class="gallery-item">
          <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" loading="lazy">
          <figcaption>
            <b>{{ $gallery->title }}</b>
            <span>{{ $gallery->caption }}</span>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="section container">
  <div class="section-heading split">
    <div>
      <span class="eyebrow">Ulasan & Rating</span>
      <h2>Pengalaman Pengunjung</h2>
    </div>
  </div>

  <div class="cards-grid two">
    <div class="content-card">
      <h3>Berikan Ulasan Anda</h3>
      @auth
        @if(auth()->user()->role === 'user')
          <form class="form-card" method="POST" action="{{ route('reviews.store', $destination) }}">
            @csrf
            <label>
              Beri Rating (1 - 5 Bintang)
              <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐ (5/5) - Sangat Memuaskan</option>
                <option value="4" selected>⭐⭐⭐⭐ (4/5) - Bagus & Menarik</option>
                <option value="3">⭐⭐⭐ (3/5) - Cukup Baik</option>
                <option value="2">⭐⭐ (2/5) - Perlu Peningkatan</option>
                <option value="1">⭐ (1/5) - Kurang Relevan</option>
              </select>
            </label>

            <label>
              Tulis Pengalaman Liburan Anda
              <textarea name="comment" placeholder="Ceritakan kesan, fasilitas, atau saran berkunjung ke destinasi ini..." required></textarea>
            </label>

            <button class="btn btn-primary" type="submit">Kirim Review Pengunjung</button>
            <small style="color: var(--slate-muted);">*Ulasan akan ditinjau oleh tim moderasi admin sebelum dipublikasikan.</small>
          </form>
        @else
          <p style="color: var(--slate-muted);">Admin tidak perlu memberikan ulasan di halaman publik.</p>
        @endif
      @else
        <p style="color: var(--slate-muted);">Silakan masuk dengan akun Anda untuk memberikan ulasan dan rating pada lokasi ini.</p>
        <a class="btn btn-primary top-space" href="{{ route('login') }}">Masuk Akun User</a>
      @endauth
    </div>

    <div class="side-stack">
      @forelse($destination->approvedReviews as $review)
        <div class="content-card">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <b>👤 {{ $review->user?->name ?? 'Pengunjung' }}</b>
            <span style="color: #F59E0B; font-weight: 800;">⭐ {{ $review->rating }}/5</span>
          </div>
          <p style="margin: 0; color: var(--slate-muted); font-size: 14px;">"{{ $review->comment }}"</p>
        </div>
      @empty
        <div class="empty-state">
          <div>💬</div>
          <h3>Belum Ada Ulasan</h3>
          <p>Jadilah orang pertama yang memberikan ulasan untuk destinasi ini!</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

@if($related->count())
<section class="section section-soft">
  <div class="container">
    <div class="section-heading split">
      <div>
        <span class="eyebrow">Destinasi Serupa</span>
        <h2>Rekomendasi Wisata {{ $destination->category?->name }} Lainnya</h2>
      </div>
      <a href="{{ route('destinations.index', ['category' => $destination->category?->slug]) }}" class="btn btn-soft">Lihat Semua Kategori</a>
    </div>

    <div class="cards-grid three">
      @foreach($related as $item)
        @include('partials.destination-card', ['destination' => $item])
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection
