<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Заполнение базы данных kinotower.
     */
    public function run(): void
    {
        $this->call([
            GenderSeeder::class,
            CountrySeeder::class,
            CategorySeeder::class,
            AdminSeeder::class,
            DemoSeeder::class,
        ]);
    }
}
