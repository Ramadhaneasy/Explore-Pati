@extends('layouts.admin')
@section('title', 'Dashboard Monitoring - Admin Explore Pati')
@section('page-title', 'Dashboard Utama Administrator')

@section('content')
<div class="admin-stats">
  <div class="admin-stat">
    <span>Total Destinasi Wisata</span>
    <b>{{ $stats['destinations'] }}</b>
    <small style="color: var(--primary);">📍 Objek Wisata Aktif</small>
  </div>
  
  <div class="admin-stat">
    <span>Pengguna Terdaftar</span>
    <b>{{ $stats['users'] }}</b>
    <small style="color: var(--emerald);">👥 Akun User Terverifikasi</small>
  </div>

  <div class="admin-stat">
    <span>Moderasi Review</span>
    <b>{{ $stats['reviews_pending'] }}</b>
    <small style="color: var(--rose);">⭐ Perlu Persetujuan</small>
  </div>

  <div class="admin-stat">
    <span>Pesan Kontak Masuk</span>
    <b>{{ $stats['messages_new'] }}</b>
    <small style="color: var(--sky);">✉️ Belum Dibaca</small>
  </div>
</div>

<div class="admin-grid two-col">
  <section class="admin-card table-card">
    <div class="admin-card-head">
      <div>
        <h2>Top 5 Destinasi Terfavorit</h2>
        <p>Diurutkan berdasarkan jumlah penyimpanan favorit terbanyak oleh pengguna.</p>
      </div>
      <a class="btn btn-soft" href="{{ route('admin.export', 'destinations') }}">📥 Export Excel (XLS)</a>
    </div>

    <table class="admin-table">
      <thead>
        <tr>
          <th>Nama Wisata</th>
          <th>Kategori</th>
          <th>Total Favorit</th>
        </tr>
      </thead>
      <tbody>
      @foreach($topDestinations as $item)
        <tr>
          <td>
            <div class="admin-place">
              <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
              <div>
                <b>{{ $item->name }}</b>
                <span>📍 {{ $item->district }}</span>
              </div>
            </div>
          </td>
          <td>
            <span class="pill mini {{ $item->category?->slug }}">{{ $item->category?->name }}</span>
          </td>
          <td>
            <b>❤️ {{ $item->favorites_count }} User</b>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </section>

  <section class="admin-card">
    <h2>Sebaran Kategori</h2>
    <p style="color: var(--slate-muted); font-size: 13px; margin: 4px 0 20px;">Statistik jumlah destinasi wisata berdasarkan kategori.</p>
    
    <div class="category-admin-grid">
      @foreach($categories as $category)
        <div>
          <span>{{ $category->icon }}</span>
          <b>{{ $category->name }}</b>
          <small>{{ $category->destinations_count }} Destinasi</small>
        </div>
      @endforeach
    </div>
  </section>
</div>

<div class="admin-grid two-col">
  <section class="admin-card">
    <div class="admin-card-head" style="padding: 0 0 18px 0; border: none;">
      <div>
        <h2>Ulasan Terbaru Pengunjung</h2>
        <p>Aktivitas ulasan dan rating terkini.</p>
      </div>
      <a href="{{ route('admin.reviews.index') }}" class="btn btn-soft" style="padding: 8px 16px; font-size: 12px;">Kelola Moderasi</a>
    </div>

    <div class="review-list">
      @foreach($latestReviews as $review)
        <article>
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <b>{{ $review->user?->name }} ➔ {{ $review->destination?->name }}</b>
            <span class="status {{ $review->status === 'approved' ? 'on' : 'draft' }}">{{ ucfirst($review->status) }}</span>
          </div>
          <p style="margin: 8px 0 0; font-size: 13px; color: var(--slate-muted);">"{{ $review->comment }}"</p>
        </article>
      @endforeach
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-head" style="padding: 0 0 18px 0; border: none;">
      <div>
        <h2>Pesan Kontak Terbaru</h2>
        <p>Pesan pertanyaan pengunjung website.</p>
      </div>
      <a href="{{ route('admin.messages.index') }}" class="btn btn-soft" style="padding: 8px 16px; font-size: 12px;">Buka Inbox</a>
    </div>

    <div class="inbox-list">
      @foreach($latestMessages as $message)
        <a href="{{ route('admin.messages.show', $message) }}">
          <div style="display: flex; justify-content: space-between;">
            <b>{{ $message->subject }}</b>
            <span class="status {{ $message->status === 'new' ? 'draft' : 'on' }}">{{ ucfirst($message->status) }}</span>
          </div>
          <span>Dari: {{ $message->name }} ({{ $message->email }})</span>
        </a>
      @endforeach
    </div>
  </section>
</div>
@endsection
