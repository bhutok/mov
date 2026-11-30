<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'director', 'writers', 'stars',
        'poster', 'release_date', 'duration', 'url_720', 'url_1080',
    ];

    protected $casts = ['release_date' => 'date'];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function getAverageRatingAttribute(): float
    {
        return round((float) ($this->ratings()->avg('rating') ?? 0), 1);
    }

    public function getFormattedDurationAttribute(): string
    {
        $hours = intdiv((int) $this->duration, 60);
        $minutes = (int) $this->duration % 60;
        return $hours ? "{$hours}j {$minutes}m" : "{$minutes}m";
    }

    public function streamingUrl(string $quality = '720p'): ?string
    {
        return $quality === '1080p' && $this->url_1080
            ? $this->url_1080
            : ($this->url_720 ?: $this->url_1080);
    }
}
