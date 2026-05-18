<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EpisodeResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'episode_number' => $this->episode_number,
            'video' => $this->video,
            'series' => new SeriesResource($this->whenLoaded('series')),
        ];
    }
}
