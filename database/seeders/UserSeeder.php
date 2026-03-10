<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Адмін
        User::create([
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Звичайні користувачі
        User::create([
            'email' => 'client1@example.com',
            'password' => Hash::make('client123'),
            'role' => 'client',
        ]);

        User::create([
            'email' => 'client2@example.com',
            'password' => Hash::make('client123'),
            'role' => 'client',
        ]);
    }
}
