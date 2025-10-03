<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Demo User One',
            'email' => 'demouser1@goteam.com',
            'password' => 'password123',
        ]);

        User::factory()->create([
            'name' => 'Demo User Two',
            'email' => 'demouser2@goteam.com',
            'password' => 'password123',
        ]);
    }
}
