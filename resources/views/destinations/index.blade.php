@extends('layouts.app')
@section('title', 'Direktori Destinasi Wisata - Explore Pati')

@section('content')
<section class="page-hero">
  <div class="container center">
    <span class="eyebrow">🗺️ Direktori Destinasi Wisata</span>
    <h1>Temukan Tempat Wisata Terbaik di Pati</h1>
    <p>Gunakan fitur pencarian dan filter kategori untuk menemukan objek wisata, keindahan alam, tempat sejarah, serta lokasi kuliner khas Pati.</p>
  </div>
</section>

<section class="section container">
  <div class="search-panel overlap">
    <form class="searchbar large" method="GET" action="{{ route('destinations.index') }}">
      <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama destinasi, alamat, atau kecamatan...">
      
      <select name="category" class="select-box">
        <option value="">Semua Kategori</option>
        @foreach($categories as $category)
          <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->icon }} {{ $category->name }}</option>
        @endforeach
      </select>

      <select name="district" class="select-box">
        <option value="">Semua Kecamatan</option>
        @foreach($districts as $district)
          <option value="{{ $district }}" @selected(request('district') === $district)>📍 {{ $district }}</option>
        @endforeach
      </select>

      <button class="btn btn-primary" type="submit">Cari Wisata</button>
      @if(request()->anyFilled(['search', 'category', 'district']))
        <a class="btn btn-soft" href="{{ route('destinations.index') }}">Reset</a>
      @endif
    </form>

    <div class="filter-row">
      <span style="font-weight: 700; font-size: 13px; color: var(--slate-muted);">Filter Cepat:</span>
      <a href="{{ route('destinations.index') }}" class="chip {{ !request('category') ? 'active' : '' }}">Semua</a>
      @foreach($categories as $cat)
        <a href="{{ route('destinations.index', ['category' => $cat->slug]) }}" class="chip {{ request('category') === $cat->slug ? 'active' : '' }}">
          {{ $cat->icon }} {{ $cat->name }}
        </a>
      @endforeach
    </div>
  </div>

  <div class="cards-grid three" style="margin-top: 40px;">
    @forelse($destinations as $destination)
      @include('partials.destination-card', ['destination' => $destination])
    @empty
      <div class="empty-state full" style="grid-column: 1 / -1;">
        <div>🔍</div>
        <h3>Destinasi Tidak Ditemukan</h3>
        <p>Maaf, tidak ada lokasi wisata yang sesuai dengan kata kunci atau filter pilihan Anda.</p>
        <a href="{{ route('destinations.index') }}" class="btn btn-primary top-space">Tampilkan Semua Destinasi</a>
      </div>
    @endforelse
  </div>

  <div class="pagination-wrap">
    {{ $destinations->links() }}
  </div>
</section>
@endsection
