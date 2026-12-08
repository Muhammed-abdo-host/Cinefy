<x-layout :title="$user->username . ' — CineFy'">
    <section class="profile-heading">
        <p class="eyebrow">Your CineFy journal</p>
        <h1>{{ $user->username }}'s profile</h1>
        <p>{{ $user->email }}</p>

        @if (session('status'))
            <p class="status-message">{{ session('status') }}</p>
        @endif

        @if ($user->profile_image)
            <img
                class="profile-avatar"
                src="{{ asset('storage/' . $user->profile_image) }}"
                alt="Profile image for {{ $user->username }}"
            >
        @endif

        <form
            id="profile-form"
            class="profile-form"
            method="POST"
            action="{{ route('profile.update') }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <label class="form-field">
                <span>Profile image</span>
                <input
                    id="profile-image-input"
                    type="file"
                    name="profile_image"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <div id="cropper-wrap" class="cropper-wrap" hidden>
                    <img id="cropper-image" alt="Adjust your profile image">
                </div>
            </label>

            @error('profile_image')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <label class="form-field">
                <span>Username</span>
                <input
                    name="username"
                    value="{{ old('username', $user->username) }}"
                    required
                    maxlength="100"
                >
            </label>

            @error('username')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <label class="form-field">
                <span>Email</span>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    maxlength="255"
                >
            </label>

            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <button type="submit">Save profile</button>
        </form>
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
