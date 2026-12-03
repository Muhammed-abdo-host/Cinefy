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

            <nav>
                <a href="{{ route('home') }}">Movies</a>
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
