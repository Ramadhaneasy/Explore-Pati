@extends('layouts.admin')
@section('title', 'Edit User - Explore Pati')
@section('page-title', 'Edit User')
@section('content')
<form class="admin-card admin-form" method="POST" action="{{ route('admin.users.update', $user) }}">
  @csrf @method('PUT')
  <label>Nama<input type="text" name="name" value="{{ old('name', $user->name) }}" required></label>
  <label>Email<input type="email" value="{{ $user->email }}" disabled></label>
  <label>Nomor WhatsApp<input type="text" name="phone" value="{{ old('phone', $user->phone) }}"></label>
  <label>Alamat<input type="text" name="address" value="{{ old('address', $user->address) }}"></label>
  <label>Status<select name="status"><option value="active" @selected(old('status', $user->status) === 'active')>Active</option><option value="inactive" @selected(old('status', $user->status) === 'inactive')>Inactive</option></select></label>
  <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn btn-soft" href="{{ route('admin.users.index') }}">Kembali</a></div>
</form>
@endsection
