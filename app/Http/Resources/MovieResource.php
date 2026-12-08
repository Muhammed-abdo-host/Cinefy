<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'release_year' => $this->release_year,
            'duration' => $this->duration,
            'director' => $this->director,
            'poster_url' => asset($this->poster),
            'genre' => $this->whenLoaded('genre', fn () => [
                'id' => $this->genre->id,
                'name' => $this->genre->name,
            ]),
            'average_rating' => $this->ratings_avg_rating_value === null
                ? null
                : round((float) $this->ratings_avg_rating_value, 1),
        ];
    }
}
