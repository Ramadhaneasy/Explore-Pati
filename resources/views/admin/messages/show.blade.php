@extends('layouts.admin')
@section('title', 'Detail Pesan - Explore Pati')
@section('page-title', 'Detail Pesan')
@section('content')
<section class="admin-grid inbox-grid">
  <div class="admin-card message-detail">
    <h2>{{ $message->subject }}</h2>
    <p><b>Nama:</b> {{ $message->name }}</p>
    <p><b>Email:</b> {{ $message->email }}</p>
    <p><b>WhatsApp:</b> {{ $message->phone ?? '-' }}</p>
    <p><b>Status:</b> {{ $message->status }}</p>
    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus Pesan</button></form>
  </div>
  <div class="admin-card message-detail">
    <h2>Isi pesan</h2>
    <p>{{ $message->message }}</p>
    @if($message->reply_message)
      <div class="alert success"><b>Balasan terakhir:</b><br>{{ $message->reply_message }}</div>
    @endif
    <form class="form-card" method="POST" action="{{ route('admin.messages.reply', $message) }}">
      @csrf
      <label>Balasan ke email pengirim<textarea name="reply_message" required>{{ old('reply_message') }}</textarea></label>
      <button class="btn btn-primary" type="submit">Kirim Balasan</button>
      <p class="small-muted">Jika MAIL_MAILER masih log, balasan disimpan di storage/logs/laravel.log.</p>
    </form>
  </div>
</section>
@endsection
