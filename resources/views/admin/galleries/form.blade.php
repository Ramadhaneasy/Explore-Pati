@extends('layouts.admin')
@section('title', $title.' - Explore Pati')
@section('page-title', $title)
@section('content')
<form class="admin-card admin-form" method="POST" action="{{ $gallery->exists ? route('admin.galeri.update', $gallery) : route('admin.galeri.store') }}" enctype="multipart/form-data">
  @csrf @if($gallery->exists) @method('PUT') @endif
  <label>Destinasi<select name="destination_id"><option value="">Tidak terhubung</option>@foreach($destinations as $destination)<option value="{{ $destination->id }}" @selected(old('destination_id', $gallery->destination_id) == $destination->id)>{{ $destination->name }}</option>@endforeach</select></label>
  <label>Judul<input type="text" name="title" value="{{ old('title', $gallery->title) }}" required></label>
  <label>Caption<input type="text" name="caption" value="{{ old('caption', $gallery->caption) }}"></label>
  <label>Foto<input type="file" name="image" accept="image/*" {{ ! $gallery->exists ? 'required' : '' }}></label>
  @if($gallery->image)<img class="admin-preview" src="{{ $gallery->image_url }}" alt="Preview">@endif
  <label>Status<select name="status"><option value="active" @selected(old('status', $gallery->status ?: 'active') === 'active')>Active</option><option value="inactive" @selected(old('status', $gallery->status) === 'inactive')>Inactive</option></select></label>
  <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-soft" href="{{ route('admin.galeri.index') }}">Kembali</a></div>
</form>
@endsection
