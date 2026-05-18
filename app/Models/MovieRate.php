<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieRate extends Model
{
    protected $fillable = ['comment', 'rate', 'movie_id', 'user_id'];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
