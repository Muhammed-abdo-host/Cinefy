<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    //
    protected $fillable = [
    'genre_id',
    'title',
    'slug',
    'description',
    'release_year',
    'duration',
    'poster',
    'director',
];
    public function genre(): BelongsTo
{
    return $this->belongsTo(Genre::class);
}

public function ratings(): HasMany
{
    return $this->hasMany(Rating::class);
}

public function comments(): HasMany
{
    return $this->hasMany(Comment::class);
}

public function favorites(): HasMany
{
    return $this->hasMany(Favorite::class);
}

}
