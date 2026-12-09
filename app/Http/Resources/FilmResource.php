<?php

namespace App\Http\Resources;

use App\Support\ApiDate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Фильм в ответах API (GET /films, GET /films/{id}).
 * Ожидает подгруженные country, categories, ratings_avg_ball и reviews_count.
 *
 * @mixin \App\Models\Film
 */
class FilmResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'duration' => $this->duration,
            'year_of_issue' => (int) $this->year_of_issue,
            'age' => $this->age,
            'link_img' => $this->link_img,
            'link_kinopoisk' => $this->link_kinopoisk,
            'link_video' => $this->link_video,
            'created_at' => ApiDate::format($this->created_at),
            'country' => [
                'id' => $this->country->id,
                'name' => $this->country->name,
            ],
            'categories' => $this->categories
                ->map(fn ($category) => ['id' => $category->id, 'name' => $category->name])
                ->values(),
            'ratingAvg' => round((float) ($this->ratings_avg_ball ?? 0), 1),
            'reviewCount' => (int) ($this->reviews_count ?? 0),
        ];
    }
}
