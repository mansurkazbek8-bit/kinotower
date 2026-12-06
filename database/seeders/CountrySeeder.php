<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            'Казахстан', 'Россия', 'США', 'Великобритания', 'Франция',
            'Германия', 'Италия', 'Испания', 'Япония', 'Южная Корея',
            'Китай', 'Индия', 'Канада', 'Австралия', 'Турция',
        ];

        foreach ($countries as $name) {
            Country::factory()->create(['name' => $name]);
        }
    }
}
