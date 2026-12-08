@props(['title' => 'CineFy'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b0d12">
    <meta name="description" content="Discover films, keep your favorites, and build your own movie journal with CineFy.">
    <script>
        (() => {
            const savedTheme = localStorage.getItem('cinefy-theme');
            const theme = savedTheme ?? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
            document.documentElement.dataset.theme = theme;
            document.documentElement.style.colorScheme = theme;
        })();
    </script>
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}" aria-label="CineFy home">
                <span class="brand-mark" aria-hidden="true">CF</span>
                <span>CineFy<span class="brand-dot">.</span></span>
            </a>

            <button
                class="nav-toggle"
                type="button"
                aria-label="Open navigation menu"
                aria-controls="site-nav"
                aria-expanded="false"
            >
                <span></span>
                <span></span>
            </button>

            <nav class="site-nav" id="site-nav" aria-label="Main navigation">
                <div class="nav-primary">
                    <a
                        class="nav-link {{ request()->routeIs('movies.*') ? 'is-active' : '' }}"
                        href="{{ route('movies.index') }}"
                        @if (request()->routeIs('movies.*')) aria-current="page" @endif
                    >Discover</a>

                    @auth
                        @if (auth()->user()->is_admin)
                            <details class="admin-nav-menu {{ request()->routeIs('admin.*') ? 'is-active' : '' }}" @if (request()->routeIs('admin.*')) open @endif>
                                <summary>Studio <span aria-hidden="true">⌄</span></summary>
                                <div class="admin-nav-popover">
                                    <a href="{{ route('admin.movies.index') }}"><span>Manage movies</span><span aria-hidden="true">↗</span></a>
                                    <a href="{{ route('admin.genres.index') }}"><span>Manage genres</span><span aria-hidden="true">↗</span></a>
                                </div>
                            </details>
                        @endif
                    @endauth
                </div>

                <div class="nav-actions">
                    @guest
                        <a class="nav-link" href="{{ route('login') }}">Log in</a>
                        <a class="nav-cta" href="{{ route('register') }}">Join CineFy <span aria-hidden="true">↗</span></a>
                    @endguest

                    @auth
                        <a class="nav-profile {{ request()->routeIs('profile.*') ? 'is-active' : '' }}" href="{{ route('profile.show') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif>
                            <span class="nav-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->username, 0, 1)) }}</span>
                            <span class="nav-profile-copy"><small>My profile</small><strong>{{ auth()->user()->username }}</strong></span>
                        </a>
                        <form class="logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Log out</button>
                        </form>
                    @endauth

                    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to light mode" title="Switch theme">
                        <span class="theme-toggle-icon" aria-hidden="true">☀</span>
                        <span class="theme-toggle-label">Light mode</span>
                    </button>
                </div>
            </nav>
        </header>

        <main class="page-content" id="main-content">
            {{ $slot }}
        </main>

        <footer class="site-footer">
            <div class="footer-main">
                <div class="footer-about">
                    <a class="brand footer-brand" href="{{ route('home') }}" aria-label="CineFy home">
                        <span class="brand-mark" aria-hidden="true">CF</span>
                        <span>CineFy<span class="brand-dot">.</span></span>
                    </a>
                    <p>A home for the films you love, the stories you share, and the ones still waiting to be found.</p>
                </div>

                <div class="footer-column">
                    <h2>Explore</h2>
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('movies.index') }}">Movie collection</a>
                </div>

                <div class="footer-column">
                    <h2>Your CineFy</h2>
                    @auth
                        <a href="{{ route('profile.show') }}">My profile</a>
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('admin.movies.index') }}">Manage movies</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}">Log in</a>
                        <a href="{{ route('register') }}">Create an account</a>
                    @endauth
                </div>

                <div class="footer-column footer-credit">
                    <h2>Made for movie lovers</h2>
                    <p>Designed with care.<br>Powered by Laravel and Blade.</p>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} CineFy. All rights reserved.</span>
                <a href="{{ route('movies.index') }}">Find your next favorite <span aria-hidden="true">↗</span></a>
            </div>
        </footer>
    </div>
</body>
</html>
