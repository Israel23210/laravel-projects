<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <meta name="description" content="Shop clothing, shoes, eyewear, jewelry and accessories at Atelier.">
    <title>Shop — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="customer-shop" id="top">
    @include('shop.partials.site-header')

    @if (session('status'))
        <p class="shop-status" role="status">{{ session('status') }}</p>
    @endif

    <main class="shop-main">
        <section class="shop-welcome">
            <div><p class="store-eyebrow">YOUR ATELIER EDIT</p><h1>Good things<br>to <em>wear.</em></h1><p>Browse the pieces. Pick what feels like you.</p></div>
            <a href="#accessories" class="shop-scroll">Explore the edit <span>↓</span></a>
        </section>

        @php
            $sections = [
                'accessories' => ['Accessories & jewelry', 'Little details, big difference.'],
                'women-clothing' => ["Women's clothing", 'Easy pieces for every day.'],
                'men-clothing' => ["Men's clothing", 'Good staples, made simple.'],
                'women-shoes' => ["Women's shoes", 'Find your next favourite pair.'],
                'men-shoes' => ["Men's shoes", 'Everyday comfort, cleaned up.'],
                'eyewear' => ['Eyewear', 'A fresh perspective.'],
            ];
        @endphp

        @foreach ($sections as $category => [$heading, $description])
            <section class="product-section" id="{{ $category }}">
                <div class="product-section-heading"><div><p class="store-eyebrow">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / THE COLLECTION</p><h2>{{ $heading }}</h2><p>{{ $description }}</p></div></div>
                <div class="product-grid">
                    @forelse ($productsByCategory->get($category, collect())->take(4) as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @empty
                        <p class="empty-category">New pieces coming soon.</p>
                    @endforelse
                </div>
                <a class="section-see-more" href="{{ route('category.show', $category) }}">See more <span>→</span></a>
            </section>
        @endforeach

        <section class="shop-signoff"><p class="store-eyebrow">THAT'S THE EDIT</p><h2>Wear what feels like you.</h2><a href="#top">Back to top ↑</a></section>
    </main>

    @include('shop.partials.site-footer')
</body>
</html>
