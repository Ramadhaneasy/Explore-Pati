@extends('layouts.app')
@section('title', 'Profil Saya - Explore Pati')

@section('content')
<section class="page-hero">
  <div class="container center">
    <span class="eyebrow">⚙️ Pengaturan Akun</span>
    <h1>Kelola Profil & Data Pengguna</h1>
    <p>Perbarui informasi profil diri, nomor telepon, dan foto avatar akun Anda.</p>
  </div>
</section>

<section class="section container profile-grid">
  <div class="content-card profile-card" style="text-align: center;">
    <img class="avatar-img" src="{{ auth()->user()->photo_url }}" alt="Foto profil {{ auth()->user()->name }}">
    <h2>{{ auth()->user()->name }}</h2>
    <p style="color: var(--slate-muted); margin-bottom: 20px;">{{ auth()->user()->email }}</p>
    
    <div style="border-top: 1px solid var(--line-light); padding-top: 20px;">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger full" type="submit">🚪 Keluar dari Akun (Logout)</button>
      </form>
    </div>
  </div>

  <div class="content-card">
    <h2>Edit Data Profil</h2>
    <form class="form-card" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <label>
        Nama Lengkap
        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required>
      </label>

      <label>
        Nomor WhatsApp / Telepon
        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="contoh: 081234567890">
      </label>

      <label>
        Alamat Domisili
        <input type="text" name="address" value="{{ old('address', auth()->user()->address) }}" placeholder="Alamat lengkap tempat tinggal">
      </label>

      <label>
        Unggah Foto Profil Baru (Maks 2MB)
        <input type="file" name="photo" accept="image/*">
      </label>

      <button class="btn btn-primary top-space" type="submit">Simpan Perubahan Profil</button>
    </form>
  </div>
</section>
@endsection
