<x-layout :title="$movie->title . ' — CineFy'">
    <p><a href="{{ route('home') }}">← Back to movies</a></p>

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
        </section>
    </main>
</x-layout>
