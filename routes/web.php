<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;


Route::get('/',[MovieController::class, 'index'])->name('home');
Route::get('/movies/{movie:slug}', [MovieController::class, 'show'])->name('movies.show');
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    Route::post('/movies/{movie:slug}/ratings', [RatingController::class, 'store'])
    ->middleware('auth')
    ->name('movies.ratings.store');

Route::post('/movies/{movie:slug}/comments', [CommentController::class, 'store'])
    ->middleware('auth')
    ->name('movies.comments.store');

    Route::post('/movies/{movie:slug}/favorite', [FavoriteController::class, 'toggle'])
    ->middleware('auth')
    ->name('movies.favorite.toggle');

    Route::get('/profile', [ProfileController::class, 'show'])
    ->middleware('auth')
    ->name('profile.show');
Route::put('/profile', [ProfileController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');
