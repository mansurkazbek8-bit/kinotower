<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * POST /auth/signup, POST /auth/signin, POST /auth/signout
 */
class AuthApiTest extends ApiTestCase
{
    private function signupData(array $override = []): array
    {
        return array_merge([
            'fio' => 'Ivanov Ivan',
            'email' => 'ivanov@ivan.kz',
            'password' => 'asdf1234',
            'birthday' => '2006-04-15',
            'gender_id' => 1,
        ], $override);
    }

    // Тест: Регистрация: 201, пользователь в БД, выданный токен работает
    public function test_signup_creates_user_and_returns_token(): void
    {
        $response = $this->postJson(self::API . '/auth/signup', $this->signupData())
            ->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('fio', 'Ivanov Ivan')
            ->assertJsonStructure(['status', 'token', 'id', 'fio']);

        $this->assertDatabaseHas('users', ['email' => 'ivanov@ivan.kz']);

        // Выданный токен работает на закрытом эндпоинте
        $this->withToken($response->json('token'))
            ->getJson(self::API . '/users/' . $response->json('id'))
            ->assertOk();
    }

    // Тест: Регистрация с неверными данными — 422 с ошибками по полям
    public function test_signup_validation(): void
    {
        User::factory()->create(['email' => 'ivanov@ivan.kz']);

        $this->postJson(self::API . '/auth/signup', $this->signupData([
            'fio' => 'I', 'password' => '123', 'birthday' => 'вчера', 'gender_id' => 99,
        ]))
            ->assertStatus(422)
            ->assertJsonPath('status', 'invalid')
            ->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
    }

    // Тест: Вход с верным паролем — 200 и токен
    public function test_signin_returns_token(): void
    {
        $user = User::factory()->create(['email' => 'ivanov@ivan.kz', 'password' => Hash::make('asdf1234')]);

        $this->postJson(self::API . '/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234'])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('id', $user->id)
            ->assertJsonStructure(['token']);
    }

    // Тест: Вход с неверным паролем — 401 "Wrong email or password"
    public function test_signin_with_wrong_password_returns_401(): void
    {
        User::factory()->create(['email' => 'ivanov@ivan.kz', 'password' => Hash::make('asdf1234')]);

        $this->postJson(self::API . '/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'wrong-pass'])
            ->assertUnauthorized()
            ->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
    }

    // Тест: Выход удаляет токен из таблицы personal_access_tokens
    public function test_signout_deletes_current_token(): void
    {
        User::factory()->create(['email' => 'ivanov@ivan.kz', 'password' => Hash::make('asdf1234')]);
        $token = $this->postJson(self::API . '/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234'])
            ->json('token');

        $this->withToken($token)->postJson(self::API . '/auth/signout')
            ->assertOk()
            ->assertExactJson(['status' => 'success']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    // Тест: Закрытый эндпоинт без токена — 401
    public function test_closed_endpoint_without_token_returns_401(): void
    {
        $this->postJson(self::API . '/auth/signout')
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Unauthenticated']);
    }
}
