<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GenresController extends Controller
{
    // Список усіх жанрів (доступно всім)
    public function index()
    {
        $genres = Genre::all();
        return response()->json($genres);
    }

    // Перегляд конкретного жанру
    public function show($id)
    {
        $genre = Genre::with('books')->findOrFail($id);
        return response()->json($genre);
    }

    // Додавання жанру (тільки admin)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $genre = Genre::create($request->only('name'));
        return response()->json($genre, 201);
    }

    // Видалення жанру (тільки admin)
    public function destroy($id)
    {
        $genre = Genre::findOrFail($id);
        $genre->delete();
        return response()->json(['message' => 'Genre deleted successfully']);
    }
}
