@extends('layouts.app')
@section('title', 'Destinasi Favorit Saya - Explore Pati')

@section('content')
<section class="page-hero">
  <div class="container center">
    <span class="eyebrow">♡ Koleksi Personal</span>
    <h1>Destinasi Wisata Favorit Anda</h1>
    <p>Daftar objek wisata yang telah Anda simpan. Akses informasi dengan cepat sebelum melakukan kunjungan.</p>
  </div>
</section>

<section class="section container">
  <div class="cards-grid three">
    @forelse($destinations as $destination)
      @include('partials.destination-card', ['destination' => $destination])
    @empty
      <div class="empty-state full" style="grid-column: 1 / -1;">
        <div>♡</div>
        <h3>Belum Ada Destinasi Favorit</h3>
        <p>Anda belum menyimpan destinasi ke daftar ini. Jelajahi katalog wisata dan tekan tombol favorit!</p>
        <a href="{{ route('destinations.index') }}" class="btn btn-primary top-space">Jelajahi Katalog Wisata</a>
      </div>
    @endforelse
  </div>

  <div class="pagination-wrap">
    {{ $destinations->links() }}
  </div>
</section>
@endsection
