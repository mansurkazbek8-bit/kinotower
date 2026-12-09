<?php

namespace Tests\Feature\Api;

use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;

/**
 * POST/GET /users/{user-id}/ratings, DELETE /users/{user-id}/ratings/{id}
 */
class UserRatingApiTest extends ApiTestCase
{
    private Film $film;

    protected function setUp(): void
    {
        parent::setUp();
        Country::create(['name' => 'США']);
        $this->film = Film::factory()->create(['name' => 'Black Mirror']);
    }

    // Тест: Новая оценка: 201, score = 5
    public function test_add_rating(): void
    {
        $user = $this->actingAsUser();

        $this->postJson(self::API . "/users/{$user->id}/ratings", ['film_id' => $this->film->id, 'ball' => 5])
            ->assertCreated()
            ->assertJsonPath('film', ['id' => $this->film->id, 'name' => 'Black Mirror'])
            ->assertJsonPath('score', 5)
            ->assertJsonStructure(['id', 'film', 'score', 'created_at']);

        $this->assertDatabaseHas('ratings', ['user_id' => $user->id, 'film_id' => $this->film->id, 'ball' => 5]);
    }

    // Тест: Повторная оценка того же фильма — 401 "Score exist"
    public function test_second_rating_for_same_film_returns_score_exist(): void
    {
        $user = $this->actingAsUser();
        Rating::create(['film_id' => $this->film->id, 'user_id' => $user->id, 'ball' => 3]);

        $this->postJson(self::API . "/users/{$user->id}/ratings", ['film_id' => $this->film->id, 'ball' => 5])
            ->assertUnauthorized()
            ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);
    }

    // Тест: Оценка вне диапазона 1–5 или несуществующий фильм — 422
    public function test_add_rating_validation(): void
    {
        $user = $this->actingAsUser();

        $this->postJson(self::API . "/users/{$user->id}/ratings", ['film_id' => 999, 'ball' => 6])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['film_id', 'ball']);

        $this->postJson(self::API . "/users/{$user->id}/ratings", ['film_id' => $this->film->id, 'ball' => 0])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ball']);
    }

    // Тест: Список своих оценок
    public function test_user_ratings_list(): void
    {
        $user = $this->actingAsUser();
        Rating::create(['film_id' => $this->film->id, 'user_id' => $user->id, 'ball' => 4]);

        $this->getJson(self::API . "/users/{$user->id}/ratings")
            ->assertOk()
            ->assertJsonCount(1, 'ratings')
            ->assertJsonPath('ratings.0.score', 4)
            ->assertJsonPath('ratings.0.film.name', 'Black Mirror');
    }

    // Тест: Оценки несуществующего пользователя — 404
    public function test_ratings_of_wrong_user_return_404(): void
    {
        $this->actingAsUser();

        $this->getJson(self::API . '/users/999/ratings')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    // Тест: Удаление своей оценки — 204
    public function test_delete_rating(): void
    {
        $user = $this->actingAsUser();
        $rating = Rating::create(['film_id' => $this->film->id, 'user_id' => $user->id, 'ball' => 4]);

        $this->deleteJson(self::API . "/users/{$user->id}/ratings/{$rating->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    }

    // Тест: Удаление несуществующей оценки — 404 "Rating not found"
    public function test_delete_wrong_rating_returns_404(): void
    {
        $user = $this->actingAsUser();

        $this->deleteJson(self::API . "/users/{$user->id}/ratings/999")
            ->assertNotFound()
            ->assertExactJson(['message' => 'Rating not found']);
    }
}
