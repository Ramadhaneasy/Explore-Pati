@extends('layouts.app')
@section('title', 'Rekomendasi Rute Wisata - Explore Pati')

@section('content')
<section class="page-hero blue-hero">
  <div class="container center">
    <span class="eyebrow">📍 Panduan Itinerary Perjalanan</span>
    <h1>Rekomendasi Rute 1 Hari Liburan di Pati</h1>
    <p>Rangkaian itinerary terstruktur untuk membantu wisatawan memanfaatkan waktu secara maksimal, mulai dari suasana alam sejuk di pagi hari hingga santai sore.</p>
  </div>
</section>

<section class="section container">
  @foreach([
    ['🌄 Pagi Hari (07:00 - 11:00)', 'Eksplorasi Keindahan Alam & Suasana Sejuk', $morning], 
    ['🍲 Siang Hari (11:30 - 14:00)', 'Santap Kuliner Khas Authentic Pati', $culinary], 
    ['🌇 Sore Hari (15:00 - 18:00)', 'Kunjungan Religi, Sejarah & Rekreasi', $evening]
  ] as [$time, $desc, $items])
    <div class="section-heading split" style="margin-top: 40px; margin-bottom: 20px;">
      <div>
        <span class="eyebrow">{{ $time }}</span>
        <h2>{{ $desc }}</h2>
      </div>
    </div>

    <div class="cards-grid three">
      @forelse($items as $destination)
        @include('partials.destination-card', ['destination' => $destination])
      @empty
        <div class="empty-state full" style="grid-column: 1 / -1;">
          <div>🗺️</div>
          <h3>Belum Ada Destinasi untuk Sesi Ini</h3>
        </div>
      @endforelse
    </div>
  @endforeach
</section>
@endsection
