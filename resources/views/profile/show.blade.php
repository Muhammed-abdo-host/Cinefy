<x-layout :title="$user->username . ' — CineFy'">
    <section class="profile-heading">
        <h1>{{ $user->username }}'s profile</h1>
        <p>{{ $user->email }}</p>
    </section>

    <div class="profile-stats">
        <div class="profile-stat">
            <strong>{{ $user->favorites->count() }}</strong>
            <span>Favorites</span>
        </div>

        <div class="profile-stat">
            <strong>{{ $user->ratings->count() }}</strong>
            <span>Ratings</span>
        </div>

        <div class="profile-stat">
            <strong>{{ $user->comments->count() }}</strong>
            <span>Comments</span>
        </div>
    </div>

    <section class="profile-section">
        <h2>Favorite movies</h2>

        @forelse ($user->favorites as $favorite)
            <article class="profile-item">
                <a href="{{ route('movies.show', $favorite->movie->slug) }}">
                    {{ $favorite->movie->title }}
                </a>
                <span>Added {{ $favorite->created_at->diffForHumans() }}</span>
            </article>
        @empty
            <p>You have no favorite movies yet.</p>
        @endforelse
    </section>

    <section class="profile-section">
        <h2>Your ratings</h2>

        @forelse ($user->ratings as $rating)
            <article class="profile-item">
                <a href="{{ route('movies.show', $rating->movie->slug) }}">
                    {{ $rating->movie->title }}
                </a>
                <span>{{ $rating->rating_value }} / 5</span>
            </article>
        @empty
            <p>You have not rated any movies yet.</p>
        @endforelse
    </section>

    <section class="profile-section">
        <h2>Your comments</h2>

        @forelse ($user->comments as $comment)
            <article class="profile-item">
                <a href="{{ route('movies.show', $comment->movie->slug) }}">
                    {{ $comment->movie->title }}
                </a>
                <p>{{ $comment->comment }}</p>
                <span>{{ $comment->created_at->diffForHumans() }}</span>
            </article>
        @empty
            <p>You have not commented on any movies yet.</p>
        @endforelse
    </section>
</x-layout>
