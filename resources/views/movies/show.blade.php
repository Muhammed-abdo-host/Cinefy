<x-layout :title="$movie->title . ' — CineFy'">
    <p>
    <a href="{{ route('movies.index') }}">← Back to movies</a>
    </p>

    <main class="movie-detail">
        <div class="poster">
            @if (file_exists(public_path($movie->poster)))
                <img src="{{ asset($movie->poster) }}" alt="Poster for {{ $movie->title }}">
            @else
                <span>🎬 Poster coming soon</span>
            @endif
        </div>

        <section>
            <p>{{ $movie->genre->name }} · {{ $movie->release_year }}</p>
            <h1>{{ $movie->title }}</h1>
            <p>{{ $movie->description }}</p>
            <p><strong>Duration:</strong> {{ $movie->duration }} minutes</p>
            <p><strong>Director:</strong> {{ $movie->director }}</p>
           @auth
    <form
        class="favorite-form"
        method="POST"
        action="{{ route('movies.favorite.toggle', $movie->slug) }}"
    >
        @csrf

        <button
            class="favorite-button {{ $isFavorite ? 'is-favorite' : '' }}"
            type="submit"
        >
            {{ $isFavorite ? 'Remove from favorites' : 'Add to favorites' }}
        </button>
    </form>
@else
    <p><a href="{{ route('login') }}">Log in</a> to save this movie.</p>
@endauth
            <div class="rating-box">
    <p>
        <strong>Community rating:</strong>
        @if ($averageRating)
            {{ number_format($averageRating, 1) }} / 5
        @else
            No ratings yet
        @endif
    </p>

    @if (session('status'))
        <p class="status-message">{{ session('status') }}</p>
    @endif

    @auth
        <form
            class="rating-form"
            method="POST"
            action="{{ route('movies.ratings.store', $movie->slug) }}"
        >
            @csrf

            <label for="rating_value">Your rating</label>

            <select id="rating_value" name="rating_value" required>
                <option value="">Choose 1–5</option>

                @for ($value = 1; $value <= 5; $value++)
                    <option
                        value="{{ $value }}"
                        @selected((int) old('rating_value', $myRating) === $value)
                    >
                        {{ $value }} / 5
                    </option>
                @endfor
            </select>

            @error('rating_value')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <button type="submit">Save rating</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Log in</a> to rate this movie.</p>
    @endauth
</div>
        </section>
    </main>
    @if ($relatedMovies->isNotEmpty())
    <section class="related-movies">
        <h2>More like this</h2>

        <div class="movies">
            @foreach ($relatedMovies as $relatedMovie)
                <article class="card">
                    <div class="poster">
                        @if (file_exists(public_path($relatedMovie->poster)))
                            <img
                                src="{{ asset($relatedMovie->poster) }}"
                                alt="Poster for {{ $relatedMovie->title }}"
                            >
                        @else
                            <span>🎬 Poster coming soon</span>
                        @endif
                    </div>

                    <div class="details">
                        <h3>
                            <a
                                class="movie-link"
                                href="{{ route('movies.show', $relatedMovie->slug) }}"
                            >
                                {{ $relatedMovie->title }}
                            </a>
                        </h3>

                        <div class="meta">
                            <div>{{ $relatedMovie->genre->name }} · {{ $relatedMovie->release_year }}</div>
                            <div>{{ $relatedMovie->duration }} minutes</div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
    <section class="comments-section">
    <h2>Comments ({{ $comments->total() }})</h2>

    @auth
        <form
            class="comment-form"
            method="POST"
            action="{{ route('movies.comments.store', $movie->slug) }}"
        >
            @csrf

            <label for="comment">Leave a comment</label>
            <textarea
                id="comment"
                name="comment"
                rows="4"
                maxlength="2000"
                required
            >{{ old('comment') }}</textarea>

            @error('comment')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <button type="submit">Add comment</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Log in</a> to join the conversation.</p>
    @endauth

    <div class="comments-list">
        @forelse ($comments as $comment)
            <article class="comment">
                <div class="comment-header">
                    <strong>{{ $comment->user->username }}</strong>
                    <time datetime="{{ $comment->created_at->toIso8601String() }}">
                        {{ $comment->created_at->diffForHumans() }}
                    </time>
                </div>
                <p>{{ $comment->comment }}</p>
            </article>
        @empty
            <p>No comments yet.</p>
        @endforelse
    </div>

    {{ $comments->links() }}
</section>
</x-layout>
