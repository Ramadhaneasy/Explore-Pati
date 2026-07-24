@extends('layouts.admin')
@section('title', 'User Admin - Explore Pati')
@section('page-title', 'Kelola User')
@section('content')
<section class="admin-card table-card">
  <div class="admin-card-head"><div><h2>Data user</h2><p>Admin dapat mengubah data non-privasi seperti nama, nomor, alamat, dan status.</p></div><a class="btn btn-soft" href="{{ route('admin.export', 'users') }}">Export XLS</a></div>
  <form class="admin-search" method="GET"><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email"><button class="btn btn-soft" type="submit">Cari</button></form>
  <table class="admin-table">
    <thead><tr><th>User</th><th>Email</th><th>WhatsApp</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($users as $user)
      <tr>
        <td><div class="user-cell"><span>{{ strtoupper(substr($user->name,0,2)) }}</span><b>{{ $user->name }}</b></div></td>
        <td>{{ $user->email }}</td><td>{{ $user->phone ?? '-' }}</td><td><span class="status {{ $user->status === 'active' ? 'on' : 'draft' }}">{{ $user->status }}</span></td>
        <td class="table-actions"><a class="btn btn-soft" href="{{ route('admin.users.edit', $user) }}">Edit</a><form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form></td>
      </tr>
    @endforeach
    </tbody>
  </table>
</section>
<div class="pagination-wrap">{{ $users->links() }}</div>
@endsection
