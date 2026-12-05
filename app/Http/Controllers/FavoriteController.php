<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    //
    public function toggle(Request $request, Movie $movie)
{
    $favorite = $request->user()
        ->favorites()
        ->where('movie_id', $movie->id)
        ->first();

    if ($favorite) {
        $favorite->delete();
        $message = 'Removed from favorites.';
    } else {
        $request->user()->favorites()->create([
            'movie_id' => $movie->id,
        ]);

        $message = 'Added to favorites.';
    }

    return back()->with('status', $message);
}
}
