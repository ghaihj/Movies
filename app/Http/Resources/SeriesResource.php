<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeriesResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'poster' => $this->poster,
            'video' => $this->video,
            'season_number' => $this->season_number,
            'story' => $this->story,
            'actors' => $this->actors,
            'trailer' => $this->trailer,
            'date_production' => $this->date_production,
        ];
    }
}
