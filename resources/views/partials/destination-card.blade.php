<article class="destination-card" data-card data-category="{{ $destination->category?->name }}" data-district="{{ $destination->district }}" data-name="{{ strtolower($destination->name.' '.$destination->district.' '.$destination->category?->name) }}">
  <div class="destination-media">
    <a href="{{ route('destinations.show', $destination) }}">
      <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" loading="lazy">
    </a>
    <div class="card-category-badge">
      <span class="pill mini {{ $destination->category?->slug }}">{{ $destination->category?->name ?? 'Wisata' }}</span>
    </div>
    <div class="card-rating-badge">
      <span>⭐ {{ $destination->rating_average ?: '4.8' }}</span>
    </div>
  </div>

  <div class="destination-body">
    <h3>
      <a href="{{ route('destinations.show', $destination) }}">{{ $destination->name }}</a>
    </h3>
    
    <p class="location">📍 {{ $destination->district }}, Pati</p>
    <p>{{ $destination->short_description }}</p>
    
    <div class="card-actions">
      <a href="{{ route('destinations.show', $destination) }}" class="btn btn-primary" style="padding: 10px 18px; font-size: 13px;">
        Jelajahi Detail
      </a>
      
      @auth
        @if(auth()->user()->role === 'user')
          @if($destination->is_favorited)
            <form method="POST" action="{{ route('favorites.destroy', $destination) }}">
              @csrf @method('DELETE')
              <button class="icon-btn active" type="submit" title="Hapus dari favorit">♥</button>
            </form>
          @else
            <form method="POST" action="{{ route('favorites.store', $destination) }}">
              @csrf
              <button class="icon-btn" type="submit" title="Simpan ke favorit">♡</button>
            </form>
          @endif
        @endif
      @else
        <a class="icon-btn" href="{{ route('login') }}" title="Masuk untuk menyimpan favorit">♡</a>
      @endauth
    </div>
  </div>
</article>
