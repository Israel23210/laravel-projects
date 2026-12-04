<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <title>Your cart — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="customer-shop cart-page storefront-page" id="top">
    @include('shop.partials.site-header')
    <main class="cart-main">
        @if (session('status'))<p class="shop-status" role="status">{{ session('status') }}</p>@endif
        <div class="cart-heading"><div><p class="store-eyebrow">A FEW GOOD CHOICES</p><h1>Your cart <span>(<span data-cart-count>{{ $cartCount }}</span>)</span></h1></div><a href="{{ route('shop.index') }}">Keep browsing →</a></div>

        <div class="cart-empty" data-cart-empty @if (!$items->isEmpty()) hidden @endif><p>Your cart is empty for now.</p><a class="dark-button" href="{{ route('shop.index') }}">Explore the shop <span>→</span></a></div>
        <div class="cart-layout" data-cart-layout @if ($items->isEmpty()) hidden @endif>
                <div class="cart-items">
                    @foreach ($items as $item)
                        <article class="cart-item" data-cart-item="{{ $item['product']->id }}">
                            <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" loading="lazy">
                            <div class="cart-item-details"><h2>{{ $item['product']->name }}</h2><p>{{ $item['product']->description }}</p><span>₦{{ number_format($item['product']->price) }}</span></div>
                            <form class="cart-quantity" method="POST" action="{{ route('cart.items.update', $item['product']) }}" data-cart-update>
                                @csrf @method('PATCH')
                                <label for="quantity-{{ $item['product']->id }}">Quantity</label>
                                <div class="quantity-stepper" role="group" aria-label="Quantity for {{ $item['product']->name }}">
                                    <button class="quantity-stepper-button" type="button" data-quantity-step="-1" aria-label="Decrease quantity" @if ($item['quantity'] <= 1) disabled @endif>−</button>
                                    <input class="quantity-stepper-input" id="quantity-{{ $item['product']->id }}" type="number" min="1" max="99" name="quantity" value="{{ $item['quantity'] }}" aria-label="Quantity">
                                    <button class="quantity-stepper-button" type="button" data-quantity-step="1" aria-label="Increase quantity">+</button>
                                </div>
                            </form>
                            <div class="cart-line-total"><span data-line-total>₦{{ number_format($item['product']->price * $item['quantity']) }}</span><form method="POST" action="{{ route('cart.items.destroy', $item['product']) }}" data-cart-remove>@csrf @method('DELETE')<button type="submit">Remove</button></form></div>
                        </article>
                    @endforeach
                </div>
                <aside class="cart-summary"><p class="store-eyebrow">ORDER SUMMARY</p><div><span>Subtotal</span><strong data-cart-subtotal>₦{{ number_format($total) }}</strong></div><p>Delivery details are collected at checkout.</p><a href="{{ route('checkout.create') }}" class="dark-button">Checkout <span>→</span></a>
                    @guest
                        <p class="account-checkout-note">No account needed. You can check out as a guest, or <a href="{{ route('register') }}">create an account</a>.</p>
                        <a class="cart-login-link" href="{{ route('login') }}">Already have an account? Log in</a>
                    @endguest
                    <a class="continue-shopping-link" href="{{ route('home') }}">Continue shopping</a>
                </aside>
        </div>
    </main>
    @include('shop.partials.site-footer')
</body>
</html>
