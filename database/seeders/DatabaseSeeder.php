<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'IT Admin',
            'email' => 'admin@example.com',
            'password' => 'ChangeMe123!',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Test Employee',
            'email' => 'test@example.com',
            'password' => 'ChangeMe123!',
            'role' => 'employee',
        ]);
    }
}
