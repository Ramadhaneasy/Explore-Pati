@extends('layouts.admin')
@section('title', 'Kategori Admin - Explore Pati')
@section('page-title', 'Kelola Kategori')
@section('content')
<section class="admin-card table-card">
  <div class="admin-card-head"><div><h2>Data kategori</h2><p>Kategori dipakai untuk filter destinasi.</p></div><a class="btn btn-primary" href="{{ route('admin.kategori.create') }}">Tambah Kategori</a></div>
  <table class="admin-table">
    <thead><tr><th>Ikon</th><th>Nama</th><th>Slug</th><th>Status</th><th>Destinasi</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($categories as $category)
      <tr>
        <td>{{ $category->icon }}</td><td>{{ $category->name }}</td><td>{{ $category->slug }}</td><td><span class="status {{ $category->status === 'active' ? 'on' : 'draft' }}">{{ $category->status }}</span></td><td>{{ $category->destinations_count }}</td>
        <td class="table-actions"><a class="btn btn-soft" href="{{ route('admin.kategori.edit', $category) }}">Edit</a><form method="POST" action="{{ route('admin.kategori.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form></td>
      </tr>
    @endforeach
    </tbody>
  </table>
</section>
<div class="pagination-wrap">{{ $categories->links() }}</div>
@endsection
