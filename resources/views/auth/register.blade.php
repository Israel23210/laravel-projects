<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <title>Create your account — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page storefront-page" id="top">
    @include('shop.partials.site-header')
    <main class="auth-layout">
        <section class="auth-story"><p class="store-eyebrow">WELCOME TO ATELIER</p><h1>A little more<br><em>you.</em></h1><p>Create an account for a quicker checkout next time. You can also shop and check out as a guest.</p><div class="auth-story-note">Style is personal. So is your space.</div></section>
        <section class="auth-card" aria-labelledby="register-heading">
            <p class="store-eyebrow">LET'S GET STARTED</p>
            <h2 id="register-heading">Create your account</h2>
            <p class="auth-subtitle">It only takes a minute.</p>
            @if ($errors->any())
                <div class="auth-errors" role="alert"><p>Please check the details below.</p><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <form class="auth-form" method="POST" action="{{ route('register.store') }}">
                @csrf
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="Your name" required autofocus>
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com" required>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" placeholder="At least 8 characters" required>
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Enter your password again" required>
                <label class="show-password-control"><input type="checkbox" data-toggle-password> Show password</label>
                <button class="dark-button auth-submit" type="submit">Create account <span>→</span></button>
            </form>
            <p class="auth-terms">By joining Atelier, your profile and order details stay together in your account.</p>
        </section>
    </main>
    @include('shop.partials.site-footer')
    <script>
        document.querySelector('[data-toggle-password]').addEventListener('change', (event) => {
            document.querySelectorAll('#password, #password_confirmation').forEach((field) => {
                field.type = event.target.checked ? 'text' : 'password';
            });
        });
    </script>
</body>
</html>
