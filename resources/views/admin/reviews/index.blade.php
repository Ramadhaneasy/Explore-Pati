@extends('layouts.admin')
@section('title', 'Review Admin - Explore Pati')
@section('page-title', 'Moderasi Review')
@section('content')
<section class="admin-card">
  <div class="admin-card-head no-pad"><div><h2>Data review</h2><p>Review user tidak langsung tampil sebelum disetujui admin.</p></div><a class="btn btn-soft" href="{{ route('admin.export', 'reviews') }}">Export XLS</a></div>
  <form class="admin-search no-pad-top" method="GET">
    <select name="status"><option value="">Semua status</option><option value="pending" @selected(request('status')==='pending')>Pending</option><option value="approved" @selected(request('status')==='approved')>Approved</option><option value="rejected" @selected(request('status')==='rejected')>Rejected</option></select>
    <button class="btn btn-soft" type="submit">Filter</button>
  </form>
  <div class="review-list top-space">
    @foreach($reviews as $review)
      <article>
        <b>{{ $review->user?->name }} untuk {{ $review->destination?->name }}</b>
        <span>⭐ {{ $review->rating }} | {{ $review->status }} | {{ $review->created_at->format('d M Y') }}</span>
        <p>{{ $review->comment }}</p>
        <div>
          <form method="POST" action="{{ route('admin.reviews.update', $review) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn btn-green" type="submit">Setujui</button></form>
          <form method="POST" action="{{ route('admin.reviews.update', $review) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn btn-soft" type="submit">Tolak</button></form>
          <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus review ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form>
        </div>
      </article>
    @endforeach
  </div>
</section>
<div class="pagination-wrap">{{ $reviews->links() }}</div>
@endsection
