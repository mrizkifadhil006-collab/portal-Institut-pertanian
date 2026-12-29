<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Commodity extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'variety',
        'plot_location',
        'planting_season',
        'status',
        'description',
        'image_path',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Commodity $commodity) {
            if (empty($commodity->slug)) {
                $base = Str::slug($commodity->title) ?: 'komoditas';
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $commodity->slug = $slug;
            }
        });
    }
}