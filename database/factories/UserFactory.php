<?php

namespace Database\Factories;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'fio' => fake()->name(),
            'birthday' => fake()->dateTimeBetween('-60 years', '-14 years')->format('Y-m-d'),
            'gender_id' => Gender::query()->inRandomOrder()->value('id') ?? Gender::factory(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
        ];
    }
}
