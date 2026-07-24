@extends('layouts.app')
@section('title', 'Kontak Kami - Explore Pati')

@section('content')
<section class="page-hero">
  <div class="container center">
    <span class="eyebrow">✉️ Hubungi Tim Admin</span>
    <h1>Kirim Pesan & Pertanyaan Wisata</h1>
    <p>Punya pertanyaan seputar destinasi wisata, kritik, atau saran untuk pengelola Explore Pati? Silakan kirim pesan melalui formulir kontak berikut.</p>
  </div>
</section>

<section class="section container contact-grid">
  <div class="content-card">
    <form class="form-card" method="POST" action="{{ route('contact.store') }}">
      @csrf
      <label>
        Nama Lengkap
        <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Masukkan nama Anda" required>
      </label>

      <label>
        Alamat Email Valid (Untuk Balasan Admin)
        <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="contoh: nama@email.com" required>
      </label>

      <label>
        Nomor WhatsApp (Opsional)
        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="contoh: 081234567890">
      </label>

      <label>
        Subjek Pesan
        <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Ringkasan topik atau pertanyaan Anda" required>
      </label>

      <label>
        Isi Pesan
        <textarea name="message" placeholder="Tuliskan detail pertanyaan atau masukan Anda..." required>{{ old('message') }}</textarea>
      </label>

      <button class="btn btn-primary" type="submit">Kirim Pesan Ke Admin</button>
    </form>
  </div>

  <div class="side-stack">
    <div class="content-card">
      <h2>Informasi Layanan</h2>
      <p style="color: var(--slate-muted); font-size: 14px;">Pesan yang dikirim melalui formulir ini akan langsung diteruskan ke dashboard administrator dan ditanggapi melalui balasan email resmi.</p>
      
      <div class="info-list" style="margin-top: 20px;">
        <span>Email Admin</span>
        <b>admin@explorepati.test</b>
      </div>
      <div class="info-list">
        <span>Wilayah</span>
        <b>Kabupaten Pati, Jawa Tengah</b>
      </div>
      <div class="info-list">
        <span>Respon</span>
        <b>1 x 24 Jam Kerja</b>
      </div>
    </div>
  </div>
</section>
@endsection
