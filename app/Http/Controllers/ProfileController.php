<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //
    public function show()
{
    $user = auth()->user()->load([
        'favorites.movie.genre',
        'ratings.movie',
        'comments.movie',
    ]);

    return view('profile.show', compact('user'));
}
}
