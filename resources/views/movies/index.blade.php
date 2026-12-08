<x-layout title="CineFy — Discover Movies">
    <section class="page-heading">
    <h1>Discover movies</h1>
    <p class="subtitle">Discover your next favorite movie.</p>
</section>
<form class="filters" method="GET" action="{{ route('movies.index') }}">
    <label class="filter-field">
        <span>Search by title</span>
        <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="For example, Inception"
        >
    </label>

    <label class="filter-field">
        <span>Genre</span>
        <select name="genre_id">
            <option value="">All genres</option>

            @foreach ($genres as $genre)
                <option
                    value="{{ $genre->id }}"
                    @selected(request('genre_id') == $genre->id)
                >
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>
    </label>
    <label class="filter-field">
    <span>Sort by</span>
    <select name="sort">
        <option value="title" @selected(request('sort', 'title') === 'title')>
            Title
        </option>
        <option value="newest" @selected(request('sort') === 'newest')>
            Newest
        </option>
        <option value="oldest" @selected(request('sort') === 'oldest')>
            Oldest
        </option>
    </select>
</label>

    <button type="submit">Search</button>
<a class="clear-filters" href="{{ route('movies.index') }}">Clear</a>
</form>
    <main class="movies">
        @forelse ($movies as $movie)
            <article class="card">
                <div class="poster">
                    @if (file_exists(public_path($movie->poster)))
                        <img src="{{ asset($movie->poster) }}" alt="Poster for {{ $movie->title }}">
                    @else
                        <span>🎬 Poster coming soon</span>
                    @endif
                </div>

                <div class="details">
                    <h2>
                      <a class="movie-link" href="{{ route('movies.show', $movie->slug) }}">
                     {{ $movie->title }}
                    </a>
                    </h2>
                    <div class="meta">
                        <div>{{ $movie->genre->name }} · {{ $movie->release_year }}</div>
                        <div>{{ $movie->duration }} minutes</div>
                        <div>Directed by {{ $movie->director }}</div>
                    </div>
                </div>
            </article>
        @empty
            <p>No movies found.</p>
        @endforelse
    </main>

    <div class="pagination">
        {{ $movies->links() }}
    </div>
</x-layout>
