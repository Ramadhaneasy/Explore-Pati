@extends('layouts.admin')
@section('title', 'Destinasi Admin - Explore Pati')
@section('page-title', 'Kelola Destinasi')
@section('content')
<section class="admin-card table-card">
  <div class="admin-card-head"><div><h2>Data destinasi</h2><p>Admin dapat tambah, edit, hapus, upload foto, dan mengatur status.</p></div><div class="admin-head-actions"><a class="btn btn-soft" href="{{ route('admin.export', 'destinations') }}">Export XLS</a><a class="btn btn-primary" href="{{ route('admin.destinasi.create') }}">Tambah Destinasi</a></div></div>
  <form class="admin-search" method="GET"><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama destinasi"><button class="btn btn-soft" type="submit">Cari</button></form>
  <table class="admin-table">
    <thead><tr><th>Destinasi</th><th>Kategori</th><th>Kecamatan</th><th>Status</th><th>Unggulan</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($destinations as $destination)
      <tr>
        <td><div class="admin-place"><img src="{{ $destination->image_url }}" alt="{{ $destination->name }}"><div><b>{{ $destination->name }}</b><span>{{ $destination->short_description }}</span></div></div></td>
        <td>{{ $destination->category?->name }}</td><td>{{ $destination->district }}</td><td><span class="status {{ $destination->status === 'active' ? 'on' : 'draft' }}">{{ $destination->status }}</span></td><td>{{ $destination->is_featured ? 'Ya' : 'Tidak' }}</td>
        <td class="table-actions"><a class="btn btn-soft" href="{{ route('admin.destinasi.edit', $destination) }}">Edit</a><form method="POST" action="{{ route('admin.destinasi.destroy', $destination) }}" onsubmit="return confirm('Hapus destinasi ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form></td>
      </tr>
    @endforeach
    </tbody>
  </table>
</section>
<div class="pagination-wrap">{{ $destinations->links() }}</div>
@endsection
