@extends('layouts.admin')
@section('title', 'Pesan Admin - Explore Pati')
@section('page-title', 'Kelola Pesan')
@section('content')
<section class="admin-card table-card">
  <div class="admin-card-head"><div><h2>Kotak pesan</h2><p>Pesan kontak dapat dibaca dan dibalas ke email pengirim.</p></div><a class="btn btn-soft" href="{{ route('admin.export', 'messages') }}">Export XLS</a></div>
  <form class="admin-search" method="GET"><select name="status"><option value="">Semua status</option><option value="new" @selected(request('status')==='new')>New</option><option value="read" @selected(request('status')==='read')>Read</option><option value="replied" @selected(request('status')==='replied')>Replied</option></select><button class="btn btn-soft" type="submit">Filter</button></form>
  <table class="admin-table">
    <thead><tr><th>Nama</th><th>Email</th><th>Subjek</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($messages as $message)
      <tr>
        <td>{{ $message->name }}</td><td>{{ $message->email }}</td><td>{{ $message->subject }}</td><td><span class="status {{ $message->status === 'replied' ? 'on' : 'draft' }}">{{ $message->status }}</span></td><td>{{ $message->created_at->format('d M Y') }}</td>
        <td class="table-actions"><a class="btn btn-soft" href="{{ route('admin.messages.show', $message) }}">Buka</a><form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form></td>
      </tr>
    @endforeach
    </tbody>
  </table>
</section>
<div class="pagination-wrap">{{ $messages->links() }}</div>
@endsection
