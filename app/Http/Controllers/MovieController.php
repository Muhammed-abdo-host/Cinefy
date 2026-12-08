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
$sort = $request->input('sort', 'title');

$sortOptions = [
    'title' => ['title', 'asc'],
    'newest' => ['release_year', 'desc'],
    'oldest' => ['release_year', 'asc'],
];

[$column, $direction] = $sortOptions[$sort] ?? $sortOptions['title'];

$movies = $query
    ->orderBy($column, $direction)
    ->orderBy('title')
    ->paginate(12)
    ->withQueryString();

    $genres = Genre::orderBy('name')->get();

    return view('movies.index', compact('movies', 'genres'));
}
public function show(Movie $movie)
{
    $movie->load('genre');

    $relatedMovies = Movie::with('genre')
        ->where('genre_id', $movie->genre_id)
        ->where('id', '!=', $movie->id)
        ->orderByDesc('release_year')
        ->limit(4)
        ->get();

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

    return view('movies.show', compact(
        'movie',
        'relatedMovies',
        'averageRating',
        'myRating',
        'comments',
        'isFavorite'
    ));
}

}
