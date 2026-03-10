<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;

class BookSeeder extends Seeder
{
    public function run()
    {
        $book1 = Book::create([
            'title' => 'Війна і мир',
            'description' => 'Епічний роман Льва Толстого.',
            'published_year' => 1869
        ]);

        $book2 = Book::create([
            'title' => '1984',
            'description' => 'Дистопічний роман Джорджа Орвелла.',
            'published_year' => 1949
        ]);

        $book3 = Book::create([
            'title' => 'Злочин і кара',
            'description' => 'Роман Федора Достоєвського.',
            'published_year' => 1866
        ]);

        // Зв'язки автори
        $book1->authors()->attach([1]); // Лев Толстой
        $book2->authors()->attach([4]); // Джордж Орвелл
        $book3->authors()->attach([2]); // Федір Достоєвський

        // Зв'язки жанри
        $book1->genres()->attach([1,4]); // Роман, Класика
        $book2->genres()->attach([3]);   // Фантастика
        $book3->genres()->attach([1,4]); // Роман, Класика
    }
}
