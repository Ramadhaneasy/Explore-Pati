@extends('layouts.app')
@section('title', 'Kuliner Khas Pati - Explore Pati')

@section('content')
<section class="page-hero green-hero">
  <div class="container center">
    <span class="eyebrow" style="background: rgba(16, 185, 129, 0.15); color: var(--emerald); border-color: rgba(16, 185, 129, 0.3);">
      🍲 Wisata Kuliner Khas
    </span>
    <h1>Pengalaman Rasa & Kuliner Authentic Pati</h1>
    <p>Nikmati kelezatan Nasi Gandul, Soto Pati, dan aneka jajanan tradisional khas Kabupaten Pati dari pusat kuliner lokal terfavorit.</p>
  </div>
</section>

<section class="section container">
  <div class="cards-grid three">
    @forelse($destinations as $destination)
      @include('partials.destination-card', ['destination' => $destination])
    @empty
      <div class="empty-state full" style="grid-column: 1 / -1;">
        <div>🍲</div>
        <h3>Belum Ada Data Kuliner</h3>
        <p>Destinasi kategori kuliner akan ditambahkan melalui panel admin.</p>
      </div>
    @endforelse
  </div>

  <div class="pagination-wrap">
    {{ $destinations->links() }}
  </div>
</section>
@endsection
