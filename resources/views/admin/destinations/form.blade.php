@extends('layouts.admin')
@section('title', $title.' - Explore Pati')
@section('page-title', $title)
@section('content')
<form class="admin-card admin-form" method="POST" action="{{ $destination->exists ? route('admin.destinasi.update', $destination) : route('admin.destinasi.store') }}" enctype="multipart/form-data">
  @csrf @if($destination->exists) @method('PUT') @endif
  <div class="form-two">
    <label>Nama destinasi<input type="text" name="name" value="{{ old('name', $destination->name) }}" required></label>
    <label>Kategori<select name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $destination->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></label>
  </div>
  <div class="form-two">
    <label>Kecamatan<input type="text" name="district" value="{{ old('district', $destination->district) }}" required></label>
    <label>Status<select name="status"><option value="active" @selected(old('status', $destination->status ?: 'active') === 'active')>Active</option><option value="draft" @selected(old('status', $destination->status) === 'draft')>Draft</option><option value="inactive" @selected(old('status', $destination->status) === 'inactive')>Inactive</option></select></label>
  </div>
  <label>Alamat<input type="text" name="address" value="{{ old('address', $destination->address) }}" required></label>
  <label>Deskripsi singkat<input type="text" name="short_description" value="{{ old('short_description', $destination->short_description) }}" required></label>
  <label>Deskripsi lengkap<textarea name="description" required>{{ old('description', $destination->description) }}</textarea></label>
  <label>Foto utama<input type="file" name="main_image" accept="image/*"></label>
  @if($destination->main_image)<img class="admin-preview" src="{{ $destination->image_url }}" alt="Preview">@endif
  <label class="inline-check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $destination->is_featured))> Jadikan destinasi unggulan</label>
  <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-soft" href="{{ route('admin.destinasi.index') }}">Kembali</a></div>
</form>
@endsection
