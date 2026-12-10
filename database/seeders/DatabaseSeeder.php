<?php

namespace Database\\Seeders;

use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('PLATFORM_ADMIN_EMAIL');
        $password = env('PLATFORM_ADMIN_PASSWORD');

        if (!$email || !$password) {
            return;
        }

        User::firstOrCreate(
            ['email' => strtolower($email)],
            [
                'name' => env('PLATFORM_ADMIN_NAME', 'Platform Administrator'),
                'password' => Hash::make($password),
                'role' => 'admin',
                'status' => 'active',
                'currency' => env('PLATFORM_CURRENCY', 'BDT'),
            ]
        );
    }
}
