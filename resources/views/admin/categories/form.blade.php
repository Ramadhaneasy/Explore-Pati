@extends('layouts.admin')
@section('title', $title.' - Explore Pati')
@section('page-title', $title)
@section('content')
<form class="admin-card admin-form" method="POST" action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}">
  @csrf @if($category->exists) @method('PUT') @endif
  <label>Nama kategori<input type="text" name="name" value="{{ old('name', $category->name) }}" required></label>
  <label>Ikon emoji<input type="text" name="icon" value="{{ old('icon', $category->icon) }}" maxlength="10"></label>
  <label>Deskripsi<input type="text" name="description" value="{{ old('description', $category->description) }}"></label>
  <label>Status<select name="status"><option value="active" @selected(old('status', $category->status ?: 'active') === 'active')>Active</option><option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactive</option></select></label>
  <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-soft" href="{{ route('admin.kategori.index') }}">Kembali</a></div>
</form>
@endsection
