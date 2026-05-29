<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed default staff and student accounts for testing.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'staff@quicksmart.com'],
            [
                'ic' => '900101-01-0001',
                'password' => 'password123',
                'role' => 'staff',
            ]
        );

        User::updateOrCreate(
            ['email' => 'student@quicksmart.com'],
            [
                'ic' => '050505-05-0505',
                'password' => 'password123',
                'role' => 'student',
            ]
        );
    }
}
