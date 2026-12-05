<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    //
    public function store(Request $request, Movie $movie)
{
    $data = $request->validate([
        'rating_value' => ['required', 'integer', 'between:1,5'],
    ]);

    $request->user()->ratings()->updateOrCreate(
        ['movie_id' => $movie->id],
        ['rating_value' => $data['rating_value']]
    );

    return back()->with('status', 'Your rating has been saved.');
}
}
