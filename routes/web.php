<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;


Route::get('/', [FilmController::class, 'index']);

Route::get('/film', [FilmController::class, 'index']);
Route::get('/film/create', [FilmController::class, 'create']);



// Menampilkan semua film
Route::get('/films', [FilmController::class, 'index']);

// Menampilkan detail satu film
Route::get('/films/{id}', [FilmController::class, 'show']);