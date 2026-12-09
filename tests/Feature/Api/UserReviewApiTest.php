<?php

namespace Tests\Feature\Api;

use App\Models\Country;
use App\Models\Film;
use App\Models\Review;
use App\Models\User;

/**
 * POST/GET /users/{user-id}/reviews, DELETE /users/{user-id}/reviews/{id}
 */
class UserReviewApiTest extends ApiTestCase
{
    private Film $film;

    protected function setUp(): void
    {
        parent::setUp();
        Country::create(['name' => 'США']);
        $this->film = Film::factory()->create(['name' => 'Black Mirror']);
    }

    // Тест: Новый отзыв: 201, is_approved = 0 (на модерации)
    public function test_add_review(): void
    {
        $user = $this->actingAsUser();

        $this->postJson(self::API . "/users/{$user->id}/reviews", ['film_id' => $this->film->id, 'message' => 'Very Good!'])
            ->assertCreated()
            ->assertJsonPath('film', ['id' => $this->film->id, 'name' => 'Black Mirror'])
            ->assertJsonPath('message', 'Very Good!')
            ->assertJsonPath('is_approved', 0)
            ->assertJsonStructure(['id', 'film', 'message', 'is_approved', 'created_at']);

        $this->assertDatabaseHas('reviews', ['user_id' => $user->id, 'film_id' => $this->film->id, 'is_approved' => 0]);
    }

    // Тест: Отзыв на несуществующий фильм / короткий текст — 422
    public function test_add_review_validation(): void
    {
        $user = $this->actingAsUser();

        $this->postJson(self::API . "/users/{$user->id}/reviews", ['film_id' => 999, 'message' => 'abc'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['film_id', 'message']);
    }

    // Тест: Список своих отзывов (чужие не попадают)
    public function test_user_reviews_list(): void
    {
        $user = $this->actingAsUser();
        Review::create(['film_id' => $this->film->id, 'user_id' => $user->id, 'message' => 'Very Good!', 'is_approved' => 1]);
        Review::create(['film_id' => $this->film->id, 'user_id' => User::factory()->create()->id, 'message' => 'Чужой отзыв']);

        $this->getJson(self::API . "/users/{$user->id}/reviews")
            ->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.message', 'Very Good!')
            ->assertJsonPath('reviews.0.is_approved', 1)
            ->assertJsonPath('reviews.0.film.name', 'Black Mirror');
    }

    // Тест: Отзывы несуществующего пользователя — 404
    public function test_reviews_of_wrong_user_return_404(): void
    {
        $this->actingAsUser();

        $this->getJson(self::API . '/users/999/reviews')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    // Тест: Писать отзыв от имени другого пользователя нельзя — 403
    public function test_reviews_of_another_user_are_forbidden(): void
    {
        $other = User::factory()->create();
        $this->actingAsUser();

        $this->postJson(self::API . "/users/{$other->id}/reviews", ['film_id' => $this->film->id, 'message' => 'Very Good!'])
            ->assertForbidden();
    }

    // Тест: Удаление своего отзыва — 204
    public function test_delete_review(): void
    {
        $user = $this->actingAsUser();
        $review = Review::create(['film_id' => $this->film->id, 'user_id' => $user->id, 'message' => 'Very Good!']);

        $this->deleteJson(self::API . "/users/{$user->id}/reviews/{$review->id}")
            ->assertNoContent();

        $this->assertSoftDeleted('reviews', ['id' => $review->id]);
    }

    // Тест: Удаление несуществующего отзыва — 404 "Review not found"
    public function test_delete_wrong_review_returns_404(): void
    {
        $user = $this->actingAsUser();

        $this->deleteJson(self::API . "/users/{$user->id}/reviews/999")
            ->assertNotFound()
            ->assertExactJson(['message' => 'Review not found']);

        $this->deleteJson(self::API . '/users/999/reviews/1')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }
}
