<x-layout :title="$movie->title . ' — CineFy'">
    <a class="back-link" href="{{ route('movies.index') }}"><span aria-hidden="true">←</span> Back to movies</a>

    <section class="detail-layout" data-reveal>
        <div class="detail-poster-shell">
            @if (file_exists(public_path($movie->poster)))
                <img src="{{ asset($movie->poster) }}" alt="Poster for {{ $movie->title }}">
            @else
                <div class="empty-state">Poster coming soon</div>
            @endif
        </div>

        <div class="detail-copy">
            <div class="detail-kicker">
                <span class="detail-category">{{ $movie->genre->name }}</span>
                <span>{{ $movie->release_year }}</span>
            </div>

            <h1>{{ $movie->title }}</h1>
            <p class="detail-description">{{ $movie->description }}</p>

            <div class="detail-facts">
                <div class="detail-fact"><span>Runtime</span><strong>{{ $movie->duration }} minutes</strong></div>
                <div class="detail-fact"><span>Director</span><strong>{{ $movie->director }}</strong></div>
                <div class="detail-fact"><span>Community score</span><strong>{{ $averageRating ? number_format($averageRating, 1) . ' / 5' : 'Not rated yet' }}</strong></div>
            </div>

            @auth
                <form class="favorite-form" method="POST" action="{{ route('movies.favorite.toggle', $movie->slug) }}">
                    @csrf
                    <button class="favorite-button {{ $isFavorite ? 'is-favorite' : '' }}" type="submit">
                        <span aria-hidden="true">{{ $isFavorite ? '♥' : '♡' }}</span>
                        {{ $isFavorite ? 'Saved to your favorites' : 'Add to favorites' }}
                    </button>
                </form>
            @else
                <p class="muted"><a href="{{ route('login') }}">Log in</a> to save this movie to your favorites.</p>
            @endauth

            <div class="rating-box">
                <p>
                    <strong>Your take matters.</strong>
                    @if ($averageRating)
                        Community average: {{ number_format($averageRating, 1) }} / 5
                    @else
                        Be the first to rate this movie.
                    @endif
                </p>

                @if (session('status'))
                    <p class="status-message">{{ session('status') }}</p>
                @endif

                @auth
                    <form class="rating-form" method="POST" action="{{ route('movies.ratings.store', $movie->slug) }}">
                        @csrf
                        <label for="rating_value">Your rating</label>
                        <select id="rating_value" name="rating_value" required>
                            <option value="">Choose 1–5</option>
                            @for ($value = 1; $value <= 5; $value++)
                                <option value="{{ $value }}" @selected((int) old('rating_value', $myRating) === $value)>
                                    {{ $value }} / 5
                                </option>
                            @endfor
                        </select>
                        <button type="submit">Save rating</button>
                        @error('rating_value')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </form>
                @else
                    <a class="button-secondary" href="{{ route('login') }}">Log in to rate</a>
                @endauth
            </div>
        </div>
    </section>

    @if ($relatedMovies->isNotEmpty())
        <section class="related-movies" data-reveal>
            <div class="section-heading-row">
                <div>
                    <p class="eyebrow">More from {{ $movie->genre->name }}</p>
                    <h2>More like this</h2>
                </div>
            </div>
            <div class="movie-grid">
                @foreach ($relatedMovies as $relatedMovie)
                    <article class="movie-card" data-reveal>
                        <a class="movie-poster-link" href="{{ route('movies.show', $relatedMovie->slug) }}" aria-label="View {{ $relatedMovie->title }}">
                            <img src="{{ asset($relatedMovie->poster) }}" alt="Poster for {{ $relatedMovie->title }}" loading="lazy">
                            <span class="movie-genre-chip">{{ $relatedMovie->genre->name }}</span>
                        </a>
                        <div class="movie-card-body">
                            <h2><a class="movie-link" href="{{ route('movies.show', $relatedMovie->slug) }}">{{ $relatedMovie->title }}</a></h2>
                            <div class="movie-card-meta">
                                <span class="movie-year">{{ $relatedMovie->release_year }}</span>
                                <span>·</span>
                                <span>{{ $relatedMovie->duration }} min</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="comments-section" data-reveal>
        <div class="discussion-heading">
            <div>
                <p class="eyebrow">The conversation</p>
                <h2>Audience notes</h2>
            </div>
            <span class="discussion-count">{{ $comments->total() }} {{ \Illuminate\Support\Str::plural('comment', $comments->total()) }}</span>
        </div>

        @auth
            <form class="comment-form" method="POST" action="{{ route('movies.comments.store', $movie->slug) }}">
                @csrf
                <label for="comment">Share what stayed with you</label>
                <textarea id="comment" name="comment" rows="4" maxlength="2000" required placeholder="Your thoughts, a favorite scene, or a feeling this film left behind…">{{ old('comment') }}</textarea>
                @error('comment')
                    <p class="form-error">{{ $message }}</p>
                @enderror
                <button type="submit">Post your note <span aria-hidden="true">↗</span></button>
            </form>
        @else
            <div class="comment-form">
                <p class="muted">Have a thought about this film?</p>
                <a class="button-secondary" href="{{ route('login') }}">Log in to join the conversation</a>
            </div>
        @endauth

        <div class="comments-list">
            @forelse ($comments as $comment)
                <article class="comment-card">
                    <div class="comment-header">
                        <strong>{{ $comment->user->username }}</strong>
                        <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
                    </div>
                    <p>{{ $comment->comment }}</p>
                </article>
            @empty
                <div class="empty-state">No notes yet. Start the conversation.</div>
            @endforelse
        </div>

        @if ($comments->hasPages())
            <div class="pagination">{{ $comments->links() }}</div>
        @endif
    </section>
</x-layout>
