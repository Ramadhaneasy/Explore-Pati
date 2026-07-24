@extends('layouts.auth')
@section('title', 'Daftar Akun Baru - Explore Pati')

@section('content')
<form class="auth-card" method="POST" action="{{ route('register.store') }}">
  @csrf
  <h2>Registrasi Akun Baru</h2>
  <p>Buat akun personal Anda untuk menikmati fitur favorit, rating, dan review wisata Pati.</p>

  <label>
    Nama Lengkap
    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap Anda" required autofocus>
  </label>

  <label>
    Alamat Email Valid
    <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh: user@explorepati.test" required>
  </label>

  <label>
    Nomor WhatsApp / HP (Opsional)
    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="contoh: 081234567890">
  </label>

  <label>
    Kata Sandi / Password (Minimal 8 Karakter)
    <input type="password" name="password" placeholder="Buat kata sandi aman Anda" required>
  </label>

  <label>
    Ulangi Konfirmasi Password
    <input type="password" name="password_confirmation" placeholder="Ketik ulang kata sandi di atas" required>
  </label>

  <button class="btn btn-primary full" type="submit" style="margin-top: 10px;">
    Buat Akun Sekarang
  </button>

  <div style="border-top: 1px solid var(--line-light); padding-top: 16px; margin-top: 10px; text-align: center;">
    <p class="auth-note">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk Ke Akun</a></p>
  </div>
</form>
@endsection
