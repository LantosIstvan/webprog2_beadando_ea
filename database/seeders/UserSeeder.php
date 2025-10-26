<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'role' => 1, // Admin rang
                'name' => 'Admin',
                'password' => 'Admin',
                'email_verified_at' => now(),
            ]
        );
        User::firstOrCreate(
            ['email' => 'user1@example.com'],
            [
                'name' => 'User1',
                'password' => 'User1',
                'email_verified_at' => now(),
            ]
        );
    }
}
