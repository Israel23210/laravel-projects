<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <title>Log in — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page storefront-page" id="top">
    @include('shop.partials.site-header')
    <main class="auth-layout login-layout">
        <section class="auth-story"><p class="store-eyebrow">GOOD TO HAVE YOU BACK</p><h1>Your style,<br><em>your space.</em></h1><p>Log in to pick up right where you left off.</p><div class="auth-story-note">Style is personal. So is your space.</div></section>
        <section class="auth-card" aria-labelledby="login-heading">
            <p class="store-eyebrow">WELCOME BACK</p>
            <h2 id="login-heading">Log in to Atelier</h2>
            <p class="auth-subtitle">Enter your details to continue.</p>
            @if ($errors->any())
                <div class="auth-errors" role="alert"><p>{{ $errors->first() }}</p></div>
            @endif
            <form class="auth-form" method="POST" action="{{ route('login.store') }}">
                @csrf
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com" required autofocus>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Your password" required>
                <label class="show-password-control"><input type="checkbox" data-toggle-password> Show password</label>
                <label class="remember-label"><input type="checkbox" name="remember" value="1"> Keep me logged in</label>
                <button class="dark-button auth-submit" type="submit">Log in <span>→</span></button>
            </form>
            <p class="auth-terms">New around here? <a href="{{ route('register') }}">Create an account</a></p>
        </section>
    </main>
    @include('shop.partials.site-footer')
    <script>
        document.querySelector('[data-toggle-password]').addEventListener('change', (event) => {
            document.getElementById('password').type = event.target.checked ? 'text' : 'password';
        });
    </script>
</body>
</html>
