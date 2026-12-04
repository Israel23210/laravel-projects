<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <title>Checkout — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="customer-shop checkout-page storefront-page" id="top">
    @include('shop.partials.site-header')
    <main class="checkout-main">
        <div class="checkout-title"><p class="store-eyebrow">ALMOST YOURS</p><h1>Checkout</h1><p>Place your order as a guest, or create an account to keep your details together.</p></div>
        @guest
            <div class="checkout-account-note"><span>Prefer an account?</span><a href="{{ route('register') }}">Create one</a><span class="note-divider">or</span><a href="{{ route('login') }}">Log in</a><small>Your cart will be here when you come back.</small></div>
        @else
            <div class="checkout-account-note"><span>Checking out as</span><strong>{{ auth()->user()->name }}</strong></div>
        @endguest

        @if ($paystackTestMode)
            <div class="checkout-test-notice"><strong>Test mode is on.</strong> No real payment will be processed. Paystack transfer confirmation may stay pending during testing; use Paystack’s test card to complete a quick successful test.</div>
        @endif

        @if ($errors->any())
            <div class="checkout-errors" role="alert"><p>Please check the details and try again.</p><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <div class="checkout-layout">
            <section class="checkout-form-panel">
                <h2>Contact and delivery</h2>
                <form class="checkout-form" method="POST" action="{{ route('checkout.store') }}">
                    @csrf
                    <label for="checkout-name">Full name</label><input id="checkout-name" name="name" type="text" value="{{ old('name', auth()->user()?->name) }}" autocomplete="name" required>
                    <label for="checkout-email">Email address</label><input id="checkout-email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" required>
                    <label for="checkout-phone">Phone number</label><input id="checkout-phone" name="phone" type="tel" value="{{ old('phone', $defaultAddress?->phone) }}" autocomplete="tel" required>
                    <label for="checkout-address">Delivery address</label><input id="checkout-address" name="address" type="text" value="{{ old('address', $defaultAddress?->address_line) }}" autocomplete="street-address" required>
                    <div class="checkout-locality"><div><label for="checkout-city">City</label><input id="checkout-city" name="city" type="text" value="{{ old('city', $defaultAddress?->city) }}" autocomplete="address-level2" required></div><div><label for="checkout-country">Country</label><input id="checkout-country" name="country" type="text" value="{{ old('country', $defaultAddress?->country ?? 'Nigeria') }}" autocomplete="country-name" required></div></div>
                    <label for="checkout-postal">Postal code <span>(optional)</span></label><input id="checkout-postal" name="postal_code" type="text" value="{{ old('postal_code', $defaultAddress?->postal_code) }}" autocomplete="postal-code">
                    @auth<label class="checkout-save-address"><input type="checkbox" name="save_address" value="1" @checked(old('save_address'))> Save this address to my account for next time</label>@endauth
                    <button class="dark-button checkout-submit" type="submit">Continue to Paystack <span>→</span></button>
                    <p class="payment-note">You’ll complete payment on Paystack’s secure checkout page. Your order is confirmed after Paystack verifies payment.</p>
                </form>
            </section>

            <aside class="checkout-order-summary"><p class="store-eyebrow">IN YOUR CART</p>
                @foreach ($items as $item)
                    <div class="checkout-line"><img src="{{ $item['product']->image_url }}" alt=""><span>{{ $item['product']->name }} <small>× {{ $item['quantity'] }}</small></span><strong>₦{{ number_format($item['product']->price * $item['quantity']) }}</strong></div>
                @endforeach
                <div class="checkout-total"><span>Subtotal</span><strong>₦{{ number_format($total) }}</strong></div>
            </aside>
        </div>
    </main>
    @include('shop.partials.site-footer')
</body>
</html>
