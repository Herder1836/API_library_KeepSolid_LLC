<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'description',
        'published_year',
    ];

    // Автори книги
    public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_authors');
    }

    // Жанри книги
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'book_genres');
    }

    // Користувачі, які додали до вибраного
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}
