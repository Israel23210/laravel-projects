<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <title>{{ $product->name }} — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="customer-shop product-page storefront-page" id="top">
    @include('shop.partials.site-header')
    <main class="product-detail-main">
        <a class="product-back-link" href="{{ route('category.show', $product->category) }}">← Back to collection</a>
        <div class="product-detail-layout">
            <div class="product-detail-image"><img src="{{ $product->image_url }}" alt="{{ $product->name }}"></div>
            <section class="product-detail-info"><p class="store-eyebrow">ATELIER PICK · {{ strtoupper(str_replace('-', ' ', $product->category)) }}</p><h1>{{ $product->name }}</h1><strong class="product-detail-price">₦{{ number_format($product->price) }}</strong><p class="product-detail-copy">{{ $product->description }}</p><p class="product-detail-availability"><span></span> Carefully selected for your everyday edit</p>
                <form method="POST" action="{{ route('cart.items.store') }}" class="add-cart-form" data-cart-add>@csrf<input type="hidden" name="product_id" value="{{ $product->id }}"><button type="submit" data-add-cart-button>Add to cart <span>+</span></button></form>
                @auth<form method="POST" action="{{ route('wishlist.store', $product) }}" class="product-detail-wishlist">@csrf<button type="submit">♡ <span>Save to wishlist</span></button></form>@else<a class="product-detail-wishlist" href="{{ route('login') }}">♡ <span>Log in to save this piece</span></a>@endauth
            </section>
        </div>
    </main>
    @include('shop.partials.site-footer')
</body>
</html>
