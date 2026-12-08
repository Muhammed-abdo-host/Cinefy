<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::withCount('movies')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.genres.index', compact('genres'));
    }

    public function create()
    {
        $genre = new Genre();

        return view('admin.genres.create', compact('genre'));
    }

    public function store(Request $request)
    {
        Genre::create($request->validate($this->genreRules()));

        return redirect()
            ->route('admin.genres.index')
            ->with('status', 'Genre created successfully.');
    }

    public function edit(Genre $genre)
    {
        return view('admin.genres.edit', compact('genre'));
    }

    public function update(Request $request, Genre $genre)
    {
        $genre->update($request->validate($this->genreRules($genre)));

        return redirect()
            ->route('admin.genres.index')
            ->with('status', 'Genre updated successfully.');
    }

    public function destroy(Genre $genre)
    {
        if ($genre->movies()->exists()) {
            return back()->with(
                'error',
                'This genre still has movies. Move or remove those movies before deleting it.'
            );
        }

        $genre->delete();

        return redirect()
            ->route('admin.genres.index')
            ->with('status', 'Genre deleted successfully.');
    }

    private function genreRules(?Genre $genre = null): array
    {
        $nameRule = Rule::unique('genres', 'name');

        if ($genre) {
            $nameRule->ignore($genre->id);
        }

        return [
            'name' => ['required', 'string', 'max:50', $nameRule],
        ];
    }
}
