<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $fillable = [
        'tmdb_id', 'title', 'original_title', 'slug', 'director',
        'release_date', 'overview', 'poster_path', 'backdrop_path',
        'vote_average', 'runtime', 'genres',
    ];

    protected $casts = [
        'release_date' => 'date',
        'genres' => 'array',
        'vote_average' => 'float',
    ];

    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster_path
            ? "https://image.tmdb.org/t/p/w500{$this->poster_path}"
            : null;
    }

    public function getBackdropUrlAttribute(): ?string
    {
        return $this->backdrop_path
            ? "https://image.tmdb.org/t/p/original{$this->backdrop_path}"
            : null;
    }
}