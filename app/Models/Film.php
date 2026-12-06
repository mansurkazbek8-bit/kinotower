<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Film extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'country_id',
        'duration',
        'year_of_issue',
        'age',
        'link_img',
        'link_kinopoisk',
        'link_video',
    ];

    /** Страна производства */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /** Жанры фильма (через таблицу category_films) */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_films')
            ->using(CategoryFilm::class)
            ->withPivot('id');
    }

    /** Отзывы к фильму */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Оценки фильма */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /** Средняя оценка фильма */
    public function averageRating(): ?float
    {
        $avg = $this->ratings()->avg('ball');

        return $avg === null ? null : round((float) $avg, 1);
    }
}
