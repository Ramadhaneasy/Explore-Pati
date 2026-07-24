@extends('layouts.auth')
@section('title', 'Masuk Akun User - Explore Pati')

@section('content')
<form class="auth-card" method="POST" action="{{ route('login.store') }}">
  @csrf
  <h2>Masuk Akun User</h2>
  <p>Silakan masuk menggunakan email dan password yang terdaftar.</p>

  <label>
    Alamat Email
    <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh: user@explorepati.test" required autofocus>
  </label>

  <label>
    Kata Sandi / Password
    <input type="password" name="password" placeholder="Masukkan password Anda" required>
  </label>

  <label class="inline-check">
    <input type="checkbox" name="remember"> Ingat Sesi Saya di Perangkat Ini
  </label>

  <button class="btn btn-primary full" type="submit" style="margin-top: 8px;">
    Masuk ke Dashboard
  </button>

  <div style="border-top: 1px solid var(--line-light); padding-top: 16px; margin-top: 8px; text-align: center;">
    <p class="auth-note"><a href="{{ route('password.request') }}">Lupa kata sandi Anda?</a></p>
    <p class="auth-note" style="margin-top: 6px;">Belum memiliki akun? <a href="{{ route('register') }}">Daftar Pengguna Baru</a></p>
    <p class="auth-note" style="margin-top: 6px; font-size: 12px; color: var(--slate-muted);">Pengelola Platform? <a href="{{ route('admin.login') }}" style="color: var(--emerald); font-weight: 700;">Masuk Portal Admin</a></p>
  </div>
</form>
@endsection
