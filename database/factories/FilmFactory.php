<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Film>
 */
class FilmFactory extends Factory
{
    public function definition(): array
    {
        $name = mb_convert_case(fake()->words(fake()->numberBetween(1, 3), true), MB_CASE_TITLE);

        return [
            'name' => $name,
            'country_id' => Country::query()->inRandomOrder()->value('id') ?? Country::factory(),
            'duration' => fake()->numberBetween(80, 180),
            'year_of_issue' => fake()->numberBetween(1980, 2026),
            'age' => fake()->randomElement([0, 6, 12, 16, 18]),
            'link_img' => null,
            'link_kinopoisk' => 'https://www.kinopoisk.ru/index.php?kp_query=' . str_replace(' ', '+', $name),
            'link_video' => 'https://www.youtube.com/results?search_query=' . str_replace(' ', '+', $name . ' трейлер'),
        ];
    }
}
