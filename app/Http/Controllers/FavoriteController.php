<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // Додати книгу до обраного
    public function store($book_id)
    {
        $book = Book::findOrFail($book_id);
        $user = auth()->user();

        $user->favorites()->syncWithoutDetaching([$book->id]);

        return response()->json(['message' => 'Book added to favorites']);
    }

    // Видалити книгу з вибраного
    public function destroy($book_id)
    {
        $book = Book::findOrFail($book_id);
        $user = auth()->user();

        $user->favorites()->detach($book->id);

        return response()->json(['message' => 'Book removed from favorites']);
    }

    // Список своїх вибраних книг
    public function index()
    {
        $user = auth()->user();
        $favorites = $user->favorites()->with('authors', 'genres')->get();
        return response()->json($favorites);
    }
}
