<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with('genre')
            ->orderBy('title')
            ->paginate(20);

        return view('admin.movies.index', compact('movies'));
    }

   public function create()
{
    $genres = Genre::orderBy('name')->get();
    $movie = new Movie();

    return view('admin.movies.create', compact('genres', 'movie'));
}

    public function store(Request $request)
    {
        $data = $request->validate($this->movieRules());

$data['poster'] = 'storage/' . $request->file('poster')->store('posters', 'public');

Movie::create($data);

return redirect()
    ->route('admin.movies.index')
    ->with('status', 'Movie created successfully.');
    }

    public function edit(Movie $movie)
    {
        $genres = Genre::orderBy('name')->get();

        return view('admin.movies.edit', compact('movie', 'genres'));
    }

    public function update(Request $request, Movie $movie)
    {
      $data = $request->validate($this->movieRules($movie));

if ($request->hasFile('poster')) {
    $oldPoster = $movie->poster;
    $data['poster'] = 'storage/' . $request->file('poster')->store('posters', 'public');

    $movie->update($data);

    if (str_starts_with($oldPoster, 'storage/')) {
        Storage::disk('public')->delete(substr($oldPoster, strlen('storage/')));
    }
} else {
    unset($data['poster']);
    $movie->update($data);
}

return redirect()
    ->route('admin.movies.index')
    ->with('status', 'Movie updated successfully.');
    }

    public function destroy(Movie $movie)
    {
        $poster = $movie->poster;

$movie->delete();

if (str_starts_with($poster, 'storage/')) {
    Storage::disk('public')->delete(
        substr($poster, strlen('storage/'))
    );
}

return redirect()
    ->route('admin.movies.index')
    ->with('status', 'Movie deleted successfully.');
    }

    private function movieRules(?Movie $movie = null): array
    {

        $slugRule = Rule::unique('movies', 'slug');

        if ($movie) {
            $slugRule->ignore($movie->id);
        }

        return [
            'genre_id' => ['required', 'integer', 'exists:genres,id'],
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:200', $slugRule],
            'description' => ['required', 'string'],
            'release_year' => ['required', 'integer', 'min:1888', 'max:2100'],
            'duration' => ['required', 'integer', 'min:1', 'max:1000'],
            'poster' => [
    $movie ? 'nullable' : 'required',
    'image',
    'mimes:jpg,jpeg,png,webp',
    'max:5120',
],
            'director' => ['required', 'string', 'max:100'],
        ];
    }
}
