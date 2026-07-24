@extends('layouts.app')
@section('title', 'Dashboard User - Explore Pati')

@section('content')
<section class="page-hero blue-hero">
  <div class="container center">
    <span class="eyebrow">👤 Dashboard Personal User</span>
    <h1>Selamat Datang Kembali, {{ auth()->user()->name }}</h1>
    <p>Pantau koleksi destinasi favorit, ulasan review wisata Anda, dan riwayat eksplorasi lokasi.</p>
  </div>
</section>

<section class="section container">
  <div class="stats-grid three-stat">
    <div class="stat-card">
      <span>Destinasi Favorit</span>
      <b>{{ auth()->user()->favorites()->count() }}</b>
    </div>
    <div class="stat-card">
      <span>Ulasan Review</span>
      <b>{{ auth()->user()->reviews()->count() }}</b>
    </div>
    <div class="stat-card">
      <span>Aktivitas Wisata</span>
      <b>{{ auth()->user()->activities()->count() }}</b>
    </div>
  </div>

  <div class="section-heading split" style="margin-top: 44px;">
    <div>
      <span class="eyebrow">Destinasi Tersimpan</span>
      <h2>Koleksi Favorit Terbaru</h2>
    </div>
    <a class="btn btn-soft" href="{{ route('favorites.index') }}">Kelola Semua Favorit ➔</a>
  </div>

  <div class="cards-grid three">
    @forelse($favorites as $destination)
      @include('partials.destination-card', ['destination' => $destination])
    @empty
      <div class="empty-state full" style="grid-column: 1 / -1;">
        <div>♡</div>
        <h3>Belum Ada Destinasi Favorit</h3>
        <p>Jelajahi katalog wisata dan klik tanda hati untuk menyimpannya di sini.</p>
      </div>
    @endforelse
  </div>

  <div class="section-heading split" style="margin-top: 44px;">
    <div>
      <span class="eyebrow">Rekomendasi Spesial</span>
      <h2>Pilihan Destinasi Populer Hari Ini</h2>
    </div>
  </div>

  <div class="cards-grid three">
    @foreach($recommended as $destination)
      @include('partials.destination-card', ['destination' => $destination])
    @endforeach
  </div>

  <div class="section-heading split" style="margin-top: 44px;">
    <div>
      <span class="eyebrow">Log Aktivitas</span>
      <h2>Riwayat Aktivitas Terakhir</h2>
    </div>
    <a class="btn btn-soft" href="{{ route('activities.index') }}">Lihat Riwayat Lengkap ➔</a>
  </div>

  <div class="content-card">
    @forelse($activities as $activity)
      <div class="activity-row">
        <span>🕒 {{ $activity->created_at->format('d M Y H:i') }}</span>
        <b>{{ $activity->description }}</b>
        @if($activity->destination)
          <a href="{{ route('destinations.show', $activity->destination) }}">Buka Wisata ➔</a>
        @endif
      </div>
    @empty
      <p style="color: var(--slate-muted); text-align: center; margin: 0;">Belum ada riwayat aktivitas.</p>
    @endforelse
  </div>
</section>
@endsection
