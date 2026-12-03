<x-layout title="Register — CineFy">
    <section class="auth-card">
        <h1>Create account</h1>

        @if ($errors->any())
            <div class="form-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="auth-form" method="POST" action="{{ route('register.store') }}">
            @csrf

            <label class="form-field">
                <span>Username</span>
                <input name="username" value="{{ old('username') }}" required maxlength="100" autocomplete="username">
            </label>

            <label class="form-field">
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </label>

            <label class="form-field">
                <span>Password</span>
                <input type="password" name="password" required minlength="8" autocomplete="new-password">
            </label>

            <label class="form-field">
                <span>Confirm password</span>
                <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
            </label>

            <button type="submit">Create account</button>
        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="{{ route('login') }}">Log in</a>
        </p>
    </section>
</x-layout>
