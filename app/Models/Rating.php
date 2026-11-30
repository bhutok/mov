<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = ['movie_id', 'session_key', 'rating'];

    protected $casts = ['rating' => 'integer'];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
