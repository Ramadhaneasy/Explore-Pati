@extends('layouts.auth')
@section('title', 'Login Admin - Explore Pati')
@section('content')
<form class="auth-card" method="POST" action="{{ route('admin.login.store') }}">
  @csrf
  <h2>Login Admin</h2>
  <p>Halaman khusus administrator. Gunakan akun admin yang sudah dibuat melalui seeder.</p>
  <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
  <label>Password<input type="password" name="password" required></label>
  <label class="inline-check"><input type="checkbox" name="remember"> Ingat saya</label>
  <button class="btn btn-primary full" type="submit">Masuk Admin</button>
  <p class="auth-note">User biasa? <a href="{{ route('login') }}">Login user</a></p>
</form>
@endsection
