<?php

namespace App\Http\Controllers;

use App\Models\Movie;

class HomeController extends Controller
{
    public function index()
    {
        $featuredMovies = Movie::with('genre')
            ->orderByDesc('release_year')
            ->orderBy('title')
            ->limit(5)
            ->get();

        $heroMovie = Movie::inRandomOrder()->first();

        return view('home', compact('featuredMovies', 'heroMovie'));
    }
}
