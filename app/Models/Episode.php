<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    protected $fillable = ['episode_number', 'series_id', 'video'];

    public function series()
    {
        return $this->belongsTo(Series::class);
    }

    public function rates()
    {
        return $this->hasMany(EpisodeRate::class);
    }
}
