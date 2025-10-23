<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CompteSeeder::class,
        ]);

        // Create test user
        \App\Models\User::factory()->create([
            'nom' => 'Admin',
            'prenom' => 'Test',
            'email' => 'admin@example.com',
        ]);
    }
}
