<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeriesRate extends Model
{
    protected $fillable = ['comment', 'rate', 'series_id', 'user_id'];

    public function series()
    {
        return $this->belongsTo(Series::class);
    }
}
