<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rating>
 */
class RatingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'film_id' => Film::query()->inRandomOrder()->value('id') ?? Film::factory(),
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            // Шкала оценок по спецификации API: от 1 до 5
            'ball' => fake()->numberBetween(1, 5),
        ];
    }
}
