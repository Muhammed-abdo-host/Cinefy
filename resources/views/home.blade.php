<x-layout title="CineFy — Home">
    <section class="home-hero">
        <div class="home-hero-content">
            <p class="subtitle">Movie Journal Website</p>
            <h1>Keep your favorite movies in one simple place.</h1>
            <p>Build a personal watchlist, rate movies, and revisit the films that stay with you.</p>

            <div class="home-hero-actions">
                <a href="{{ route('movies.index') }}">Browse movies</a>

                @guest
                    <a href="{{ route('register') }}">Create account</a>
                @endguest
            </div>
        </div>

        @if ($heroMovie)
            <a href="{{ route('movies.show', $heroMovie->slug) }}">
                <img
                    class="home-hero-image"
                    src="{{ asset($heroMovie->poster) }}"
                    alt="Poster for {{ $heroMovie->title }}"
                >
            </a>
        @endif
    </section>

    <section class="featured-section">
        <div class="featured-heading">
            <div>
                <p class="subtitle">Featured Movies</p>
                <h2>Some movies ready to explore</h2>
            </div>

            <a href="{{ route('movies.index') }}">Open all movies</a>
        </div>

        <main class="movies">
            @forelse ($featuredMovies as $movie)
                <article class="card">
                    <div class="poster">
                        <img
                            src="{{ asset($movie->poster) }}"
                            alt="Poster for {{ $movie->title }}"
                        >
                    </div>

                    <div class="details">
                        <h2>
                            <a
                                class="movie-link"
                                href="{{ route('movies.show', $movie->slug) }}"
                            >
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
                <p>No featured movies yet.</p>
            @endforelse
        </main>
    </section>
</x-layout>
