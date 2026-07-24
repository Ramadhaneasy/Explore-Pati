<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['destination_id', 'title', 'image', 'caption', 'status'];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (Str::startsWith($this->image, ['assets/', 'http://', 'https://'])) {
            return asset($this->image);
        }

        return asset('storage/'.$this->image);
    }
}
