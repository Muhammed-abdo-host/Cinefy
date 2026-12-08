<x-layout title="Manage movies — CineFy">
    <section class="page-heading">
        <p class="eyebrow">The library desk</p>
        <h1>Manage movies</h1>
        <p class="admin-page-description">Keep the collection current and ready to explore.</p>

        @if (session('status'))
            <p class="status-message">{{ session('status') }}</p>
        @endif

        <a href="{{ route('admin.movies.create') }}">Add a movie</a>
    </section>

    <section class="admin-movies">
        @forelse ($movies as $movie)
            <article class="profile-item">
                <div>
                    <strong>{{ $movie->title }}</strong>
                    <span>{{ $movie->genre->name }} · {{ $movie->release_year }}</span>
                </div>

                <div>
                    <a href="{{ route('admin.movies.edit', $movie) }}">Edit</a>

                    <form
                        method="POST"
                        action="{{ route('admin.movies.destroy', $movie) }}"
                        onsubmit="return confirm('Delete this movie? Its ratings, comments, and favorites will also be deleted.');"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <p>No movies found.</p>
        @endforelse
    </section>

    {{ $movies->links() }}
</x-layout>
