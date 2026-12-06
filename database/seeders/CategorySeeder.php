<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Родительский жанр => поджанры
        $tree = [
            'Боевик'      => ['Боевик-триллер', 'Супергеройский'],
            'Комедия'     => ['Романтическая комедия', 'Чёрная комедия'],
            'Драма'       => ['Историческая драма', 'Биография'],
            'Фантастика'  => ['Космическая фантастика', 'Киберпанк'],
            'Ужасы'       => ['Мистика'],
            'Мультфильм'  => ['Аниме'],
            'Детектив'    => [],
            'Приключения' => [],
            'Мелодрама'   => [],
            'Документальный' => [],
        ];

        foreach ($tree as $parentName => $children) {
            $parent = Category::factory()->create(['name' => $parentName]);

            foreach ($children as $childName) {
                Category::factory()->childOf($parent)->create(['name' => $childName]);
            }
        }
    }
}
