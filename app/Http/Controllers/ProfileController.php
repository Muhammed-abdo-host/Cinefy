<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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
public function update(Request $request)
{
    $user = $request->user();

    $data = $request->validate([
        'username' => [
            'required',
            'string',
            'max:100',
            Rule::unique('users', 'username')->ignore($user->id),
        ],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
        ],
        'profile_image' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ]);

    $newImagePath = null;

    if ($request->hasFile('profile_image')) {
        $newImagePath = $request->file('profile_image')
            ->store('profile-images', 'public');
    }

    $oldImagePath = $user->profile_image;

    $user->fill([
        'name' => $data['username'],
        'username' => $data['username'],
        'email' => $data['email'],
    ]);

    if ($newImagePath) {
        $user->profile_image = $newImagePath;
    }

    $user->save();

    if ($newImagePath && $oldImagePath) {
        Storage::disk('public')->delete($oldImagePath);
    }

    return back()->with('status', 'Profile updated successfully.');
}
}
