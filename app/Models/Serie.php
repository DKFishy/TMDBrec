<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Serie extends Model
{
    protected $fillable = [
        'tmdb_id',
        'name',
        'language',
        'overview',
        'first_air_date',
        'genre_ids',
    ];
}
