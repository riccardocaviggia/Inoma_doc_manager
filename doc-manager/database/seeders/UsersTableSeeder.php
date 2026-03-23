<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin1@example.com'],
            [
                'name' => 'AdminOne',
                'email_verified_at' => now(),
                'password' => Hash::make('Password1!'),
                'is_administrator' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin2@example.com'],
            [
                'name' => 'AdminTwo',
                'email_verified_at' => now(),
                'password' => Hash::make('Password1!'),
                'is_administrator' => true,
            ]
        );

        // Two standard users
        User::updateOrCreate(
            ['email' => 'user1@example.com'],
            [
                'name' => 'UserOne',
                'email_verified_at' => now(),
                'password' => Hash::make('Password1!'),
                'is_administrator' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user2@example.com'],
            [
                'name' => 'UserTwo',
                'email_verified_at' => now(),
                'password' => Hash::make('Password1!'),
                'is_administrator' => false,
            ]
        );
    }
}
