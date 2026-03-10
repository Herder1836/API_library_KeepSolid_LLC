<?php

/** @var \Laravel\Lumen\Routing\Router $router */

use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\GenresController;

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// Auth маршрути
$router->post('/api/register', 'AuthController@register');
$router->post('/api/login', 'AuthController@login');
$router->get('/api/me', ['middleware' => 'auth', 'uses' => 'AuthController@me']);

// Перегляд книг (доступно всім)
$router->get('/api/books', 'BookController@index');
$router->get('/api/books/{id}', 'BookController@show');

// CRUD книги (тільки admin)
$router->group(['middleware' => ['auth', 'role:admin']], function () use ($router) {
    $router->post('/api/books', 'BookController@store');
    $router->delete('/api/books/{id}', 'BookController@destroy');
    $router->get('/api/books/export/csv', 'BookController@exportCsv');
});

// Вибране (тільки авторизований користувач)
$router->group(['middleware' => 'auth'], function () use ($router) {
    $router->post('/api/favorites/{book_id}', 'FavoriteController@store');
    $router->delete('/api/favorites/{book_id}', 'FavoriteController@destroy');
    $router->get('/api/favorites', 'FavoriteController@index');
});

// Автори
$router->get('/api/authors', 'AuthorsController@index');
$router->get('/api/authors/{id}', 'AuthorsController@show');

$router->group(['middleware' => ['auth', 'role:admin']], function () use ($router) {
    $router->post('/api/authors', 'AuthorsController@store');
    $router->delete('/api/authors/{id}', 'AuthorsController@destroy');
});

// Жанри
$router->get('/api/genres', 'GenresController@index');
$router->get('/api/genres/{id}', 'GenresController@show');

$router->group(['middleware' => ['auth', 'role:admin']], function () use ($router) {
    $router->post('/api/genres', 'GenresController@store');
    $router->delete('/api/genres/{id}', 'GenresController@destroy');
});
