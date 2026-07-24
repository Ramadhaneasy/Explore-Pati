@extends('layouts.admin')
@section('title', 'Galeri Admin - Explore Pati')
@section('page-title', 'Kelola Galeri')
@section('content')
<section class="admin-card">
  <div class="admin-card-head no-pad"><div><h2>Foto galeri</h2><p>Galeri dapat dihubungkan ke destinasi tertentu.</p></div><a class="btn btn-primary" href="{{ route('admin.galeri.create') }}">Tambah Foto</a></div>
  <div class="gallery-admin-grid top-space">
    @foreach($galleries as $gallery)
      <div><img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}"><b>{{ $gallery->title }}</b><span>{{ $gallery->destination?->name }}</span><div class="table-actions"><a class="btn btn-soft" href="{{ route('admin.galeri.edit', $gallery) }}">Edit</a><form method="POST" action="{{ route('admin.galeri.destroy', $gallery) }}" onsubmit="return confirm('Hapus foto ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form></div></div>
    @endforeach
  </div>
</section>
<div class="pagination-wrap">{{ $galleries->links() }}</div>
@endsection
