<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    private const MESSAGES = [
        'Отличный фильм, смотрел на одном дыхании!',
        'Сюжет затянут, но актёры играют прекрасно.',
        'Пересматриваю уже третий раз — не надоедает.',
        'Красивая картинка и музыка, рекомендую.',
        'Ожидал большего, концовка разочаровала.',
        'Лучший фильм, который я видел в этом году.',
        'Неплохо для одного раза посмотреть.',
        'Очень атмосферно, смотрел всей семьёй.',
        'Спецэффекты на высоте, сюжет простоват.',
        'Глубокий фильм, заставляет задуматься.',
    ];

    public function definition(): array
    {
        return [
            'film_id' => Film::query()->inRandomOrder()->value('id') ?? Film::factory(),
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'message' => fake()->randomElement(self::MESSAGES),
            'is_approved' => fake()->boolean(60) ? 1 : 0,
        ];
    }
}
