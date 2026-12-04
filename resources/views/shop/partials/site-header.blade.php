<header class="atelier-header">
    <div class="atelier-header-row">
        <a class="store-brand atelier-header-brand" href="{{ route('home') }}" aria-label="Atelier home">atelier<span>.</span></a>
        <div class="atelier-header-right">
            <form class="atelier-search-form" method="GET" action="{{ route('shop.search') }}" role="search"><label class="sr-only" for="atelier-search">Search Atelier</label><input id="atelier-search" type="search" name="q" value="{{ request('q') }}" placeholder="Search Atelier" minlength="2" required><button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg></button></form>
            <a class="atelier-cart-link" href="{{ route('cart.index') }}" aria-label="Cart, {{ array_sum(session('cart', [])) }} items" title="Cart"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h16l-1.5 12h-13L4 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/></svg><b data-cart-count>{{ array_sum(session('cart', [])) }}</b></a>
            <nav class="atelier-account-nav" aria-label="Account navigation">
                @auth
                    <a class="atelier-user-link" href="{{ route('account.profile', ['section' => 'dashboard']) }}" aria-label="Open your profile" title="Profile"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.7-3.1 3.2-5 7-5s6.3 1.9 7 5"/></svg><span>Profile</span></a>
                    <a class="atelier-explore-link" href="{{ route('home') }}#collections">Explore</a>
                    <form class="atelier-logout-form" method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out</button></form>
                @else
                    <a class="atelier-user-link" href="{{ route('login') }}" aria-label="Log in to your account" title="Log in"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.7-3.1 3.2-5 7-5s6.3 1.9 7 5"/></svg><span>Log in</span></a>
                    <a class="atelier-explore-link" href="{{ route('home') }}#collections">Explore</a>
                @endauth
            </nav>
        </div>
    </div>
</header>
