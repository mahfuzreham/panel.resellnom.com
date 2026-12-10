<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Public developer sandbox credentials published in ShurjoPay's official integration guide.
        // PaymentMethod's encrypted:array cast encrypts these credentials before they reach the database.
        PaymentMethod::firstOrCreate(
            ['adapter' => 'shurjopay', 'name' => 'ShurjoPay Sandbox'],
            [
                'instructions' => null,
                'credentials' => [
                    'username' => 'sp_sandbox',
                    'password' => 'pyyk97hu&6u6',
                    'prefix' => 'NOK',
                    'environment' => 'sandbox',
                    'customer_address' => 'Bangladesh',
                    'customer_city' => 'Dhaka',
                    'customer_post_code' => '1200',
                ],
                'currencies' => ['BDT', 'USD'],
                'status' => 'active',
                'sort_order' => 10,
            ]
        );

        $email = env('PLATFORM_ADMIN_EMAIL');
        $password = env('PLATFORM_ADMIN_PASSWORD');

        if (! $email || ! $password) {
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
