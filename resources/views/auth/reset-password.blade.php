@extends('layouts.auth')
@section('title', 'Reset Password - Explore Pati')
@section('content')
<form class="auth-card" method="POST" action="{{ route('password.update') }}">
  @csrf
  <h2>Reset Password</h2>
  <input type="hidden" name="token" value="{{ $token }}">
  <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
  <label>Password Baru<input type="password" name="password" required></label>
  <label>Konfirmasi Password Baru<input type="password" name="password_confirmation" required></label>
  <button class="btn btn-primary full" type="submit">Simpan Password</button>
</form>
@endsection
