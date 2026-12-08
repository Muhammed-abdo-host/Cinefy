<x-layout title="CineFy — A journal for movie lovers">
    <section class="home-hero" data-reveal>
        <div class="home-hero-content">
            <p class="eyebrow">A little more than a watchlist</p>
            <h1>Stories that stay with you. <span>Movies that bring us together.</span></h1>
            <p>Find your next favorite, keep the ones you love close, and make every film part of your own story.</p>

            <div class="home-hero-actions">
                <a href="{{ route('movies.index') }}">Explore movies <span class="button-arrow" aria-hidden="true">↗</span></a>
                @guest
                    <a href="{{ route('register') }}">Create your journal</a>
                @endguest
                @auth
                    <a href="{{ route('profile.show') }}">Open your journal</a>
                @endauth
            </div>

            <div class="hero-steps" aria-label="How CineFy works">
                <span><b>01</b> Discover films</span>
                <span><b>02</b> Rate and discuss</span>
                <span><b>03</b> Keep your favorites</span>
            </div>
        </div>

        @if ($heroMovie)
            <div class="hero-visual" data-reveal>
                <a class="hero-poster" href="{{ route('movies.show', $heroMovie->slug) }}" aria-label="Discover {{ $heroMovie->title }}">
                    <img src="{{ asset($heroMovie->poster) }}" alt="Poster for {{ $heroMovie->title }}">
                    <span class="hero-poster-caption">
                        <span>Tonight's pick · {{ $heroMovie->release_year }}</span>
                        <strong>{{ $heroMovie->title }}</strong>
                    </span>
                </a>
                <div class="hero-float-note" aria-hidden="true">
                    <span class="note-star">✦</span>
                    <span><small>A film journal for</small><strong>your kind of stories</strong></span>
                </div>
            </div>
        @endif
    </section>

    <section class="featured-section" data-reveal>
        <div class="featured-heading">
            <div>
                <p class="eyebrow">A good place to start</p>
                <h2>Featured movies</h2>
            </div>
            <a href="{{ route('movies.index') }}">See the full collection <span aria-hidden="true">↗</span></a>
        </div>

        <div class="movie-grid">
            @forelse ($featuredMovies as $movie)
                <article class="movie-card" data-reveal>
                    <a class="movie-poster-link" href="{{ route('movies.show', $movie->slug) }}" aria-label="View {{ $movie->title }}">
                        <img src="{{ asset($movie->poster) }}" alt="Poster for {{ $movie->title }}" loading="lazy">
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
                <p class="empty-state">No featured movies yet. Check back soon.</p>
            @endforelse
        </div>
    </section>
</x-layout>
