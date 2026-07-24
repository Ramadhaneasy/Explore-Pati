@extends('layouts.app')
@section('title', 'Galeri Foto Wisata - Explore Pati')

@section('content')
<section class="page-hero">
  <div class="container center">
    <span class="eyebrow">🖼️ Galeri Visual Wisata</span>
    <h1>Dokumentasi Foto Destinasi Pati</h1>
    <p>Koleksi dokumentasi keindahan alam, tempat bersejarah, dan momen perjalanan di berbagai objek wisata Kabupaten Pati.</p>
  </div>
</section>

<section class="section container">
  <div class="gallery-grid">
    @forelse($galleries as $gallery)
      <figure class="gallery-item">
        <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" loading="lazy">
        <figcaption>
          <b>{{ $gallery->title }}</b>
          <span>📍 {{ $gallery->destination?->name ?? 'Explore Pati' }}</span>
        </figcaption>
      </figure>
    @empty
      <div class="empty-state full" style="grid-column: 1 / -1;">
        <div>📷</div>
        <h3>Belum Ada Foto Galeri</h3>
        <p>Dokumentasi galeri akan ditambahkan secara berkala.</p>
      </div>
    @endforelse
  </div>

  <div class="pagination-wrap">
    {{ $galleries->links() }}
  </div>
</section>
@endsection
