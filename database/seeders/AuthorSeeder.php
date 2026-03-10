<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run()
    {
        Author::insert([
            ['name' => 'Лев Толстой'],
            ['name' => 'Федір Достоєвський'],
            ['name' => 'Олександр Пушкін'],
            ['name' => 'Джордж Орвелл']
        ]);
    }
}
