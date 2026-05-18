<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    protected $fillable = ['name', 'poster', 'story', 'actors', 'trailer', 'date_production', 'tag_id', 'season_number'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function rates()
    {
        return $this->hasMany(MovieRate::class);
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}
