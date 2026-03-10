<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'description',
        'genre',
        'release_year',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function movieLists()
    {
        return $this->belongsToMany(MovieList::class);
    }
}
