<?php

namespace Tests\Feature\Api;

use App\Models\User;

/**
 * GET /users/{id}, PUT /users, DELETE /users
 */
class UserApiTest extends ApiTestCase
{
    // Тест: Профиль: все поля по спецификации
    public function test_user_profile(): void
    {
        $user = $this->actingAsUser(['fio' => 'Ivanov Ivan', 'birthday' => '2006-04-15', 'gender_id' => 1]);

        $this->getJson(self::API . '/users/' . $user->id)
            ->assertOk()
            ->assertExactJson([
                'id' => $user->id,
                'fio' => 'Ivanov Ivan',
                'email' => $user->email,
                'birthday' => '2006-04-15',
                'gender' => ['id' => 1, 'name' => 'Мужской'],
                'reviewCount' => 0,
                'ratingCount' => 0,
            ]);
    }

    // Тест: Чужой профиль — 403
    public function test_user_profile_of_another_user_is_forbidden(): void
    {
        $other = User::factory()->create();
        $this->actingAsUser();

        $this->getJson(self::API . '/users/' . $other->id)->assertForbidden();
    }

    // Тест: Несуществующий пользователь — 404 "User not found"
    public function test_user_profile_wrong_id_returns_404(): void
    {
        $this->actingAsUser();

        $this->getJson(self::API . '/users/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    // Тест: Изменение профиля: данные обновились в БД
    public function test_update_user(): void
    {
        $user = $this->actingAsUser();

        $this->putJson(self::API . '/users', [
            'fio' => 'Petrov Petr',
            'email' => 'petrov@petr.kz',
            'birthday' => '2005-01-20',
            'gender_id' => 2,
        ])
            ->assertOk()
            ->assertExactJson(['status' => 'success']);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'fio' => 'Petrov Petr', 'email' => 'petrov@petr.kz', 'gender_id' => 2]);
    }

    // Тест: Изменение профиля с неверными данными / занятым email — 422
    public function test_update_user_validation(): void
    {
        User::factory()->create(['email' => 'busy@mail.kz']);
        $this->actingAsUser();

        $this->putJson(self::API . '/users', ['fio' => '', 'email' => 'busy@mail.kz', 'birthday' => 'x', 'gender_id' => 5])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['fio', 'email', 'birthday', 'gender_id']);
    }

    // Тест: Удаление аккаунта — 204, мягкое удаление
    public function test_delete_user(): void
    {
        $user = $this->actingAsUser();

        $this->deleteJson(self::API . '/users')
            ->assertNoContent();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }
}
