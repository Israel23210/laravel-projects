<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf9f6">
    <title>{{ $heading }} — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="customer-shop storefront-page" id="top">
    @include('shop.partials.site-header')
    <main class="category-main">
        <a class="category-back" href="{{ route('home') }}">← Back to all collections</a>
        <div class="category-title"><div><h1>{{ $heading }}</h1><p>{{ $description }}</p></div></div>
        @if (session('status'))<p class="shop-status" role="status">{{ session('status') }}</p>@endif
        <div class="product-grid category-product-grid">
            @forelse ($products as $product)
                @include('shop.partials.product-card', ['product' => $product])
            @empty
                <p class="empty-category">New pieces coming soon.</p>
            @endforelse
        </div>
        <nav class="collection-pagination" aria-label="Collection pages">
                <span class="pagination-context">Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}</span>
                <div class="pagination-actions">
                    @if ($products->onFirstPage())
                        <span class="pagination-disabled">← Previous</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}">← Previous</a>
                    @endif
                    <span class="pagination-page">{{ $products->currentPage() }} / {{ $products->lastPage() }}</span>
                    @if ($products->hasMorePages())
                        <a class="pagination-next" href="{{ $products->nextPageUrl() }}">Next <span>→</span></a>
                    @else
                        <span class="pagination-disabled">Next →</span>
                    @endif
                </div>
        </nav>
    </main>
    @include('shop.partials.site-footer')
</body>
</html>
