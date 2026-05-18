<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = ['name', 'poster', 'video', 'story', 'actors', 'trailer', 'date_production', 'tag_id', 'season_number'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function rates()
    {
        return $this->hasMany(MovieRate::class);
    }
}
