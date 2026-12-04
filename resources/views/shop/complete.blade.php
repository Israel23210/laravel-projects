<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <title>Payment confirmed — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="customer-shop complete-page storefront-page" id="top">
    @include('shop.partials.site-header')
    <main class="complete-main">
        <span class="complete-mark" aria-hidden="true">✓</span>
        <p class="store-eyebrow">PAYMENT CONFIRMED</p>
        <h1>Your order is in.</h1>
        <p class="complete-copy">Paystack confirmed your payment. Keep this order reference for your records.</p>
        <div class="order-reference"><span>ORDER REFERENCE</span><strong>{{ $orderNumber }}</strong></div>
        <a href="{{ route('home') }}" class="dark-button">Back to the shop <span>→</span></a>
    </main>
    @include('shop.partials.site-footer')
</body>
</html>
