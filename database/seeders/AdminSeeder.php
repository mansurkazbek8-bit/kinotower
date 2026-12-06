<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Администратор по умолчанию: admin@kinotower.kz / admin123
     */
    public function run(): void
    {
        Admin::factory()->create([
            'name' => 'Администратор',
            'email' => 'admin@kinotower.kz',
            'password' => 'admin123',
        ]);
    }
}
