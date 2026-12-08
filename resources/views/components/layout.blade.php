@props(['title' => 'CineFy'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}">CineFy</a>

            <nav class="site-nav">
<a href="{{ route('movies.index') }}">Movies</a>
    @guest
        <a href="{{ route('login') }}">Log in</a>
        <a href="{{ route('register') }}">Register</a>
    @endguest

    @auth
        <span class="user-greeting">
        <a href="{{ route('profile.show') }}">My profile</a>
            Hi, {{ auth()->user()->username }}
        </span>

        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
        @if (auth()->user()->is_admin)
    <a href="{{ route('admin.movies.index') }}">Manage movies</a>
    <a href="{{ route('admin.genres.index') }}">Manage genres</a>
@endif
    @endauth
</nav>
        </header>

        <div class="page-content">
            {{ $slot }}
        </div>

        <footer class="site-footer">
            <span>CineFy</span>
            <span>Discover your next favorite movie.</span>
        </footer>
    </div>
</body>
</html>
