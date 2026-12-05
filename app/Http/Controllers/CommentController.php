<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    //
    public function store(Request $request, Movie $movie)
{
    $data = $request->validate([
        'comment' => ['required', 'string', 'min:2', 'max:2000'],
    ]);

    $request->user()->comments()->create([
        'movie_id' => $movie->id,
        'comment' => $data['comment'],
    ]);

    return back()->with('status', 'Your comment has been added.');
}
}
