<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    //
public function index(Request $request)
{
    $search = trim($request->input('search', ''));
    $genreId = $request->input('genre_id');

    $query = Movie::with('genre');

    if ($search !== '') {
        $query->where('title', 'like', "%{$search}%");
    }

    if ($genreId) {
        $query->where('genre_id', $genreId);
    }

    $movies = $query
        ->orderBy('title')
        ->paginate(12)
        ->withQueryString();

    $genres = Genre::orderBy('name')->get();

    return view('movies.index', compact('movies', 'genres'));
}
public function show(Movie $movie)
{
    $movie->load('genre');

    $averageRating = $movie->ratings()->avg('rating_value');

    $myRating = $movie->ratings()
        ->where('user_id', auth()->id())
        ->value('rating_value');

        $comments = $movie->comments()
    ->with('user')
    ->latest()
    ->paginate(10);

$isFavorite = auth()->check()
    && auth()->user()->favorites()
        ->where('movie_id', $movie->id)
        ->exists();

    return view('movies.show', compact('movie', 'averageRating', 'myRating','comments','isFavorite'));
}

}
