<x-layout title="Discover movies — CineFy">
    <section class="catalog-heading" data-reveal>
        <div>
            <p class="eyebrow">The CineFy collection</p>
            <h1>Find your next favorite.</h1>
            <p>Search the collection, explore a genre, and find something worth remembering.</p>
        </div>
        <span class="catalog-count"><strong>{{ $movies->total() }}</strong> titles to discover</span>
    </section>

    <form class="filter-panel" method="GET" action="{{ route('movies.index') }}" data-reveal>
        <label class="filter-field">
            <span>Search by title</span>
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Try Inception or Parasite"
                aria-label="Search movies by title"
            >
        </label>

        <label class="filter-field">
            <span>Genre</span>
            <select name="genre_id" aria-label="Filter by genre">
                <option value="">All genres</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}" @selected(request('genre_id') == $genre->id)>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="filter-field">
            <span>Sort by</span>
            <select name="sort" aria-label="Sort movies">
                <option value="title" @selected(request('sort', 'title') === 'title')>Title</option>
                <option value="newest" @selected(request('sort') === 'newest')>Newest</option>
                <option value="oldest" @selected(request('sort') === 'oldest')>Oldest</option>
            </select>
        </label>

        <button type="submit">Search <span aria-hidden="true">↗</span></button>
        <a class="clear-filters" href="{{ route('movies.index') }}">Clear</a>
    </form>

    <div class="catalog-results-note" data-reveal>
        <span class="results-indicator" aria-hidden="true"></span>
        <p>Showing <strong>{{ $movies->firstItem() ?? 0 }}–{{ $movies->lastItem() ?? 0 }}</strong> of <strong>{{ $movies->total() }}</strong> films</p>
        @if (request('search'))
            <span class="active-filter">Title: “{{ request('search') }}”</span>
        @endif
    </div>

    <section class="movie-grid" aria-label="Movie results">
        @forelse ($movies as $movie)
            <article class="movie-card" data-reveal>
                <a class="movie-poster-link" href="{{ route('movies.show', $movie->slug) }}" aria-label="View {{ $movie->title }}">
                    @if (file_exists(public_path($movie->poster)))
                        <img src="{{ asset($movie->poster) }}" alt="Poster for {{ $movie->title }}" loading="lazy">
                    @else
                        <span class="empty-state">Poster coming soon</span>
                    @endif
                    <span class="movie-genre-chip">{{ $movie->genre->name }}</span>
                </a>
                <div class="movie-card-body">
                    <h2><a class="movie-link" href="{{ route('movies.show', $movie->slug) }}">{{ $movie->title }}</a></h2>
                    <div class="movie-card-meta">
                        <span class="movie-year">{{ $movie->release_year }}</span>
                        <span>·</span>
                        <span>{{ $movie->duration }} min</span>
                        <span>·</span>
                        <span>{{ $movie->director }}</span>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <p>No movies match those filters.</p>
                <a href="{{ route('movies.index') }}">Clear filters</a>
            </div>
        @endforelse
    </section>

    @if ($movies->hasPages())
        <div class="pagination">{{ $movies->links() }}</div>
    @endif
</x-layout>
