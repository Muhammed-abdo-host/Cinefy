<form
    class="admin-form genre-form"
    method="POST"
    action="{{ $genre->exists
        ? route('admin.genres.update', $genre)
        : route('admin.genres.store') }}"
>
    @csrf

    @if ($genre->exists)
        @method('PUT')
    @endif

    <label class="form-field">
        <span>Genre name</span>
        <input
            name="name"
            value="{{ old('name', $genre->name) }}"
            required
            maxlength="50"
            autocomplete="off"
            placeholder="For example, Documentary"
        >
    </label>

    @error('name')
        <p class="form-error">{{ $message }}</p>
    @enderror

    <p class="form-hint">Choose a short name that helps people find similar films.</p>

    <div class="admin-form-actions">
        <button type="submit">{{ $genre->exists ? 'Save changes' : 'Create genre' }}</button>
        <a class="button-secondary" href="{{ route('admin.genres.index') }}">Cancel</a>
    </div>
</form>
