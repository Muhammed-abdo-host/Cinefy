<?php

use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;


Route::get('/',[MovieController::class, 'index'])->name('home');
Route::get('/movies/{movie:slug}', [MovieController::class, 'show'])->name('movies.show');
