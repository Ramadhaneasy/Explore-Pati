<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'description', 'address',
        'district', 'main_image', 'status', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }


    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->main_image) {
            return asset('assets/images/hero-pati.jpg');
        }

        if (Str::startsWith($this->main_image, ['assets/', 'http://', 'https://'])) {
            return asset($this->main_image);
        }

        return asset('storage/'.$this->main_image);
    }

    public function getRatingAverageAttribute(): float
    {
        return round((float) $this->approvedReviews()->avg('rating'), 1);
    }

    public function getRatingCountAttribute(): int
    {
        return $this->approvedReviews()->count();
    }

    public function getIsFavoritedAttribute(): bool
    {
        return auth()->check() && auth()->user()->role === 'user' && $this->favorites()->where('user_id', auth()->id())->exists();
    }
}
