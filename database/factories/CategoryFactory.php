<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => mb_convert_case(fake()->unique()->word(), MB_CASE_TITLE),
            'parent_id' => null,
        ];
    }

    /**
     * Поджанр указанного родительского жанра.
     */
    public function childOf(Category $parent): static
    {
        return $this->state(fn () => ['parent_id' => $parent->id]);
    }
}
