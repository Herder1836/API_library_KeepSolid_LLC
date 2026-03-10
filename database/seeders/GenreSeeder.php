<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run()
    {
        Genre::insert([
            ['name' => 'Роман'],
            ['name' => 'Драма'],
            ['name' => 'Фантастика'],
            ['name' => 'Класика']
        ]);
    }
}
