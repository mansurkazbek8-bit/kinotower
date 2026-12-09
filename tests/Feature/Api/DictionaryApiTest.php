<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;

/**
 * GET /categories, GET /countries, GET /genders
 */
class DictionaryApiTest extends ApiTestCase
{
    // Тест: Жанры: родительский жанр и количество фильмов
    public function test_categories_with_parent_and_film_count(): void
    {
        $action = Category::create(['name' => 'Боевик']);
        $western = Category::create(['name' => 'Вестерн', 'parent_id' => $action->id]);
        $country = Country::create(['name' => 'США']);
        Film::factory(2)->create(['country_id' => $country->id])
            ->each(fn (Film $film) => $film->categories()->attach($western->id));

        $this->getJson(self::API . '/categories')
            ->assertOk()
            ->assertJsonPath('categories.0', [
                'id' => $action->id, 'name' => 'Боевик', 'parentCategory' => null, 'filmCount' => 0,
            ])
            ->assertJsonPath('categories.1', [
                'id' => $western->id, 'name' => 'Вестерн',
                'parentCategory' => ['id' => $action->id, 'name' => 'Боевик'],
                'filmCount' => 2,
            ]);
    }

    // Тест: Страны: количество фильмов
    public function test_countries_with_film_count(): void
    {
        $usa = Country::create(['name' => 'США']);
        Country::create(['name' => 'Казахстан']);
        Film::factory(3)->create(['country_id' => $usa->id]);

        $this->getJson(self::API . '/countries')
            ->assertOk()
            ->assertJsonPath('countries.0', ['id' => $usa->id, 'name' => 'США', 'filmCount' => 3])
            ->assertJsonPath('countries.1.filmCount', 0);
    }

    // Тест: Полы: Мужской и Женский
    public function test_genders(): void
    {
        $this->getJson(self::API . '/genders')
            ->assertOk()
            ->assertExactJson(['genders' => [
                ['id' => 1, 'name' => 'Мужской'],
                ['id' => 2, 'name' => 'Женский'],
            ]]);
    }
}
