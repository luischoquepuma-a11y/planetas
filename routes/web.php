<?php

use App\Http\Controllers\NasaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NasaController::class, 'index'])->name('nasa.index');
Route::get('/planeta/{planet}', [NasaController::class, 'planet'])->name('nasa.planet');
Route::post('/favorite/toggle', [NasaController::class, 'toggleFavorite'])->name('nasa.favorite.toggle');
Route::get('/favorites', [NasaController::class, 'favorites'])->name('nasa.favorites');
