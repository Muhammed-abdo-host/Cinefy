<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'genre_id' => ['nullable', 'integer', 'exists:genres,id'],
            'sort' => ['nullable', 'in:title,newest,oldest'],
        ]);

        $query = Movie::with('genre')
            ->withAvg('ratings', 'rating_value');

        if (! empty($filters['search'])) {
            $query->where('title', 'like', '%' . trim($filters['search']) . '%');
        }

        if (! empty($filters['genre_id'])) {
            $query->where('genre_id', $filters['genre_id']);
        }

        $sortOptions = [
            'title' => ['title', 'asc'],
            'newest' => ['release_year', 'desc'],
            'oldest' => ['release_year', 'asc'],
        ];

        [$column, $direction] = $sortOptions[$filters['sort'] ?? 'title'];

        $movies = $query
            ->orderBy($column, $direction)
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        return MovieResource::collection($movies);
    }

    public function show(Movie $movie)
    {
        $movie->load('genre')->loadAvg('ratings', 'rating_value');

        return new MovieResource($movie);
    }
}
