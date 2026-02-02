<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'tmdb_id',
        'title',
        'language',
        'overview',
        'release_date',
        'genre_ids',
    ];
    
    public function scopeLanguage($query, string $language)
    {
        return $query->where('language', $language);
    }
}
