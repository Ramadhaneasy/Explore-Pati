@extends('layouts.auth')
@section('title', 'Lupa Password - Explore Pati')
@section('content')
<form class="auth-card" method="POST" action="{{ route('password.email') }}">
  @csrf
  <h2>Lupa Password</h2>
  <p>Masukkan email akun. Link reset akan dikirim melalui sistem email Laravel.</p>
  <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
  <button class="btn btn-primary full" type="submit">Kirim Link Reset</button>
  <p class="auth-note"><a href="{{ route('login') }}">Kembali ke login</a></p>
</form>
@endsection
