<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

/**
 * GET /films, GET /films/{id}, GET /films/{film-id}/reviews
 */
class FilmApiTest extends ApiTestCase
{
    private Country $usa;
    private Country $japan;
    private Category $drama;
    private Category $anime;

    protected function setUp(): void
    {
        parent::setUp();

        $this->usa = Country::create(['name' => 'США']);
        $this->japan = Country::create(['name' => 'Япония']);
        $this->drama = Category::create(['name' => 'Драма']);
        $cartoon = Category::create(['name' => 'Мультфильм']);
        $this->anime = Category::create(['name' => 'Аниме', 'parent_id' => $cartoon->id]);

        $films = [
            ['Интерстеллар', $this->usa, 2014, [$this->drama]],
            ['Зелёная миля', $this->usa, 1999, [$this->drama]],
            ['Унесённые призраками', $this->japan, 2001, [$this->anime]],
        ];
        foreach ($films as [$name, $country, $year, $categories]) {
            $film = Film::factory()->create(['name' => $name, 'country_id' => $country->id, 'year_of_issue' => $year]);
            $film->categories()->attach(collect($categories)->pluck('id'));
        }
    }

    // Тест: Список фильмов: код 200, JSON, есть page/size/total и все поля фильма
    public function test_films_list_has_pagination_fields_and_film_structure(): void
    {
        $this->getJson(self::API . '/films')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('page', 1)
            ->assertJsonPath('size', 3)
            ->assertJsonPath('total', 3)
            ->assertJsonStructure(['films' => [[
                'id', 'name', 'duration', 'year_of_issue', 'age', 'link_img', 'link_kinopoisk',
                'link_video', 'created_at', 'country' => ['id', 'name'], 'categories' => [['id', 'name']],
                'ratingAvg', 'reviewCount',
            ]]]);
    }

    // Тест: По умолчанию сортировка по названию А→Я
    public function test_films_are_sorted_by_name_asc_by_default(): void
    {
        $this->getJson(self::API . '/films')
            ->assertJsonPath('films.*.name', ['Зелёная миля', 'Интерстеллар', 'Унесённые призраками']);
    }

    // Тест: Пагинация: 2-я страница по 2 фильма — остаётся 1 фильм
    public function test_films_page_and_size(): void
    {
        $this->getJson(self::API . '/films?page=2&size=2')
            ->assertOk()
            ->assertJsonPath('page', 2)
            ->assertJsonPath('size', 1)
            ->assertJsonPath('total', 3)
            ->assertJsonPath('films.0.name', 'Унесённые призраками');
    }

    // Тест: Сортировка по году по убыванию
    public function test_films_sort_by_year_desc(): void
    {
        $this->getJson(self::API . '/films?sortBy=year&sortDir=desc')
            ->assertJsonPath('films.*.year_of_issue', [2014, 2001, 1999]);
    }

    // Тест: Сортировка по среднему рейтингу
    public function test_films_sort_by_rating(): void
    {
        $user = User::factory()->create();
        $low = Film::where('name', 'Интерстеллар')->first();
        $high = Film::where('name', 'Зелёная миля')->first();
        Rating::create(['film_id' => $low->id, 'user_id' => $user->id, 'ball' => 2]);
        Rating::create(['film_id' => $high->id, 'user_id' => $user->id, 'ball' => 5]);

        $this->getJson(self::API . '/films?sortBy=rating&sortDir=desc')
            ->assertJsonPath('films.0.name', 'Зелёная миля')
            ->assertJsonPath('films.0.ratingAvg', 5.0)
            ->assertJsonPath('films.1.name', 'Интерстеллар');
    }

    // Тест: Фильтр по стране, по жанру (с поджанрами) и поиск по названию
    public function test_films_filter_by_country_category_and_search(): void
    {
        $this->getJson(self::API . '/films?country=' . $this->japan->id)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.country.name', 'Япония');

        $this->getJson(self::API . '/films?category=' . $this->drama->id)
            ->assertJsonPath('total', 2);

        // Фильтр по родительскому жанру включает поджанры (Мультфильм -> Аниме)
        $this->getJson(self::API . '/films?category=' . $this->anime->parent_id)
            ->assertJsonPath('total', 1);

        $this->getJson(self::API . '/films?search=миля')
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.name', 'Зелёная миля');
    }

    // Тест: Неверные параметры (sortBy=abc, size=0) — ошибка 422
    public function test_films_invalid_query_parameters_return_422(): void
    {
        $this->getJson(self::API . '/films?sortBy=abc&sortDir=up&size=0')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['sortBy', 'sortDir', 'size']);
    }

    // Тест: Один фильм по id: страна, жанры, дата в формате ISO-8601
    public function test_film_by_id(): void
    {
        $film = Film::where('name', 'Интерстеллар')->first();

        $this->getJson(self::API . '/films/' . $film->id)
            ->assertOk()
            ->assertJsonPath('id', $film->id)
            ->assertJsonPath('name', 'Интерстеллар')
            ->assertJsonPath('country.name', 'США')
            ->assertJsonPath('categories.0.name', 'Драма')
            ->assertJsonPath('created_at', fn ($value) => (bool) preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d\.\d{3}Z$/', $value));
    }

    // Тест: Несуществующий фильм — 404 "Film not found"
    public function test_film_by_wrong_id_returns_404(): void
    {
        $this->getJson(self::API . '/films/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Film not found']);
    }

    // Тест: Отзывы к фильму: только одобренные
    public function test_film_reviews_return_only_approved(): void
    {
        $film = Film::first();
        $user = User::factory()->create(['fio' => 'Иванов Иван']);
        Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Одобренный', 'is_approved' => 1]);
        Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'На модерации', 'is_approved' => 0]);

        $this->getJson(self::API . "/films/{$film->id}/reviews")
            ->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.message', 'Одобренный')
            ->assertJsonPath('reviews.0.user.fio', 'Иванов Иван')
            ->assertJsonStructure(['reviews' => [['id', 'user' => ['id', 'fio'], 'message', 'created_at']]]);
    }

    // Тест: Отзывы к несуществующему фильму — 404
    public function test_film_reviews_for_wrong_film_return_404(): void
    {
        $this->getJson(self::API . '/films/999/reviews')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Film not found']);
    }
}
