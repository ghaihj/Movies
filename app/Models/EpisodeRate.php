<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EpisodeRate extends Model
{
    protected $fillable = ['comment', 'rate', 'episode_id', 'user_id'];

    public function episode()
    {
        return $this->belongsTo(Episode::class);
    }
}
