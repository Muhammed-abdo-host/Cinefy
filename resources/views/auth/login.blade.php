<x-layout title="Log in — CineFy">
    <section class="auth-card">
        <p class="eyebrow">Your film journal</p>
        <h1>Log in</h1>
        <p class="auth-description">Pick up where your movie story left off.</p>

        @if ($errors->any())
            <div class="form-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="auth-form" method="POST" action="{{ route('login.store') }}">
            @csrf

            <label class="form-field">
                <span>Email or username</span>
                <input name="login" value="{{ old('login') }}" required autocomplete="username">
            </label>

            <label class="form-field">
                <span>Password</span>
                <input type="password" name="password" required autocomplete="current-password">
            </label>

            <label class="remember-field">
                <input type="checkbox" name="remember" value="1">
                <span>Remember me</span>
            </label>

            <button type="submit">Log in</button>
        </form>

        <p class="auth-switch">
            New to CineFy?
            <a href="{{ route('register') }}">Create an account</a>
        </p>
    </section>
</x-layout>
