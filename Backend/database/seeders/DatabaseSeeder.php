<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create example users with different roles
        // Default student created via factory
        User::factory()->create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'role' => 'student',
        ]);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'InProvider User',
            'email' => 'inprovider@example.com',
            'role' => 'inprovider',
        ]);

        User::factory()->create([
            'name' => 'ExProvider User',
            'email' => 'exprovider@example.com',
            'role' => 'exprovider',
        ]);
    }
}
