<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    // Додавання книги (тільки admin)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'published_year' => 'nullable|integer',
            'authors' => 'array', // массив id авторов
            'genres' => 'array',  // массив id жанров
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::create($request->only(['title', 'description', 'published_year']));

        if ($request->has('authors')) {
            $book->authors()->sync($request->authors);
        }

        if ($request->has('genres')) {
            $book->genres()->sync($request->genres);
        }

        return response()->json($book->load('authors', 'genres'), 201);
    }

    // Видалення книги (тільки admin)
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return response()->json(['message' => 'Book deleted successfully']);
    }

    // Експорт книг у CSV (тільки admin)
public function exportCsv()
    {
        $books = Book::with('authors','genres')->get();

        $callback = function() use ($books) {
            $handle = fopen('php://output','w');
            // BOM UTF-8
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle,['ID','Title','Description','Year','Authors','Genres']);

            foreach($books as $b){
                fputcsv($handle, [
                    $b->id,
                    $b->title,
                    $b->description,
                    $b->published_year,
                    $b->authors ? implode(', ',$b->authors->pluck('name')->toArray()) : '',
                    $b->genres ? implode(', ',$b->genres->pluck('name')->toArray()) : ''
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type'=>'text/csv; charset=UTF-8',
            'Content-Disposition'=>'attachment; filename="books.csv"',
            'Cache-Control'=>'no-store, no-cache',
            'Pragma'=>'no-cache',
        ]);
    }

    // Перегляд книги (доступно всім)
    public function show($id)
    {
        $book = Book::with('authors', 'genres')->findOrFail($id);
        return response()->json($book);
    }

    // Список усіх книг (доступно всім)
    public function index()
    {
        $books = Book::with('authors', 'genres')->get();
        return response()->json($books);
    }
}
