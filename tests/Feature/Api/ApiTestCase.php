<?php

namespace Tests\Feature\Api;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Общая база для тестов REST API: чистая БД и справочник полов.
 */
abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase;

    protected const API = '/api/v1';

    protected function setUp(): void
    {
        parent::setUp();

        Gender::create(['name' => 'Мужской']);
        Gender::create(['name' => 'Женский']);
    }

    /** Создать пользователя и авторизоваться им (Bearer-токен Sanctum) */
    protected function actingAsUser(array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        Sanctum::actingAs($user);

        return $user;
    }
}
