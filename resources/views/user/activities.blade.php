@extends('layouts.app')
@section('title', 'Riwayat Aktivitas - Explore Pati')

@section('content')
<section class="page-hero">
  <div class="container center">
    <span class="eyebrow">📜 Log Interaksi Akun</span>
    <h1>Riwayat Aktivitas Pengguna</h1>
    <p>Catatan kronologis aktivitas Anda, termasuk melihat detail wisata, menambahkan favorit, dan mengirimkan ulasan.</p>
  </div>
</section>

<section class="section container">
  <div class="content-card">
    @forelse($activities as $activity)
      <div class="activity-row">
        <span>🕒 {{ $activity->created_at->format('d M Y H:i') }}</span>
        <b>{{ $activity->description }}</b>
        @if($activity->destination)
          <a href="{{ route('destinations.show', $activity->destination) }}">Lihat Objek Wisata ➔</a>
        @endif
      </div>
    @empty
      <div class="empty-state">
        <div>📜</div>
        <h3>Belum Ada Riwayat Aktivitas</h3>
        <p>Aktivitas Anda saat menjelajahi platform akan tercatat secara otomatis di sini.</p>
      </div>
    @endforelse
  </div>

  <div class="pagination-wrap">
    {{ $activities->links() }}
  </div>
</section>
@endsection
