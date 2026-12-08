<form
    class="admin-form"
    method="POST"
    enctype="multipart/form-data"
    action="{{ $movie->exists
        ? route('admin.movies.update', $movie)
        : route('admin.movies.store') }}"
>
    @csrf

    @if ($movie->exists)
        @method('PUT')
    @endif

    <label class="form-field">
        <span>Title</span>
        <input
            name="title"
            value="{{ old('title', $movie->title) }}"
            required
            maxlength="150"
        >
    </label>
    @error('title')
        <p class="form-error">{{ $message }}</p>
    @enderror

    <label class="form-field">
        <span>Slug</span>
        <input
            name="slug"
            value="{{ old('slug', $movie->slug) }}"
            required
            maxlength="200"
        >
    </label>
    @error('slug')
        <p class="form-error">{{ $message }}</p>
    @enderror

    <label class="form-field">
        <span>Genre</span>
        <select name="genre_id" required>
            <option value="">Choose a genre</option>
            @foreach ($genres as $genre)
                <option
                    value="{{ $genre->id }}"
                    @selected(old('genre_id', $movie->genre_id) == $genre->id)
                >
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>
    </label>
    @error('genre_id')
        <p class="form-error">{{ $message }}</p>
    @enderror

    <label class="form-field">
        <span>Description</span>
        <textarea name="description" rows="5" required>{{ old('description', $movie->description) }}</textarea>
    </label>
    @error('description')
        <p class="form-error">{{ $message }}</p>
    @enderror

    <label class="form-field">
        <span>Release year</span>
        <input
            type="number"
            name="release_year"
            value="{{ old('release_year', $movie->release_year) }}"
            min="1888"
            max="2100"
            required
        >
    </label>
    @error('release_year')
        <p class="form-error">{{ $message }}</p>
    @enderror

    <label class="form-field">
        <span>Duration in minutes</span>
        <input
            type="number"
            name="duration"
            value="{{ old('duration', $movie->duration) }}"
            min="1"
            max="1000"
            required
        >
    </label>
    @error('duration')
        <p class="form-error">{{ $message }}</p>
    @enderror

    @if ($movie->exists)
        <div class="form-field">
            <span>Current poster</span>
            <img
                class="admin-poster-preview"
                src="{{ asset($movie->poster) }}"
                alt="Current poster for {{ $movie->title }}"
            >
        </div>
    @endif

    <label class="form-field">
        <span>{{ $movie->exists ? 'Replace poster (optional)' : 'Poster image' }}</span>
        <input
            type="file"
            name="poster"
            accept=".jpg,.jpeg,.png,.webp"
            @if (! $movie->exists) required @endif
        >
    </label>
    @error('poster')
        <p class="form-error">{{ $message }}</p>
    @enderror

    <label class="form-field">
        <span>Director</span>
        <input
            name="director"
            value="{{ old('director', $movie->director) }}"
            maxlength="100"
            required
        >
    </label>
    @error('director')
        <p class="form-error">{{ $message }}</p>
    @enderror

    <button type="submit">
        {{ $movie->exists ? 'Update movie' : 'Create movie' }}
    </button>
</form>
