<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class FavoriteSeeder extends Seeder
{
    public function run()
    {
        $user1 = User::where('email', 'client1@example.com')->first();
        $user2 = User::where('email', 'client2@example.com')->first();

        // Користувач 1 вибрав книги 1 і 2
        $user1->favorites()->attach([1,2]);

        // Користувач 2 вибрав книгу 3
        $user2->favorites()->attach([3]);
    }
}
