<x-layout title="Manage genres — CineFy">
    <section class="page-heading">
        <p class="eyebrow">The library desk</p>
        <h1>Manage genres</h1>
        <p class="admin-page-description">Organize movies into clear, easy-to-browse collections.</p>

        @if (session('status'))
            <p class="status-message">{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p class="form-error">{{ session('error') }}</p>
        @endif

        <a href="{{ route('admin.genres.create') }}">Add a genre</a>
    </section>

    <section class="admin-movies">
        @forelse ($genres as $genre)
            <article class="profile-item">
                <div>
                    <strong>{{ $genre->name }}</strong>
                    <span>{{ $genre->movies_count }} movies</span>
                </div>

                <div>
                    <a href="{{ route('admin.genres.edit', $genre) }}">Edit</a>

                    @if ($genre->movies_count === 0)
                        <form
                            method="POST"
                            action="{{ route('admin.genres.destroy', $genre) }}"
                            onsubmit="return confirm('Delete this genre?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    @else
                        <span>Move its movies before deleting</span>
                    @endif
                </div>
            </article>
        @empty
            <p>No genres found.</p>
        @endforelse
    </section>

    {{ $genres->links() }}
</x-layout>
