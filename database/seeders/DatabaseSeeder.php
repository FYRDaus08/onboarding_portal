<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Accessory;
use App\Models\Department;
use App\Models\IssueCategory;
use App\Models\KbCategory;

class DatabaseSeeder extends Seeder
{
    // use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['IT', 'Human Resources', 'Finance', 'Operations'] as $name) {
            Department::firstOrCreate(['name' => $name]);
        }
        foreach (['Device Care', 'Troubleshooting', 'Physical & System Hygiene', 'Using Your Laptop'] as $name) {
            KbCategory::firstOrCreate(['name' => $name]);
        }
        foreach (['Hardware', 'Software', 'Network', 'Account & Access', 'Security'] as $name) {
            IssueCategory::firstOrCreate(['name' => $name]);
        }
        foreach (['Charger', 'Laptop bag', 'Mouse', 'Docking station'] as $name) {
            Accessory::firstOrCreate(['name' => $name]);
        }
        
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

        $this->call(KbArticleSeeder::class);
    }
}
