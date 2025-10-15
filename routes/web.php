<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return '<h1>Sobre o Projeto Laravel</h1><p>Esta é uma página criada para testar o Laravel!</p>';
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/blog', [PostController::class, 'index']);

