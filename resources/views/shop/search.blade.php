<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="theme-color" content="#faf9f6"><title>Search — Atelier</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="customer-shop" id="top">
    @include('shop.partials.site-header')
    <main class="category-main"><div class="category-title"><div><p class="store-eyebrow">THE ATELIER EDIT</p><h1>Search results</h1><p>Results for “{{ $query }}”</p></div><span>{{ $products->total() }} pieces</span></div>
        @if ($products->isEmpty())<p class="empty-category">No pieces matched that search. Try another term.</p>@else<div class="product-grid category-product-grid">@foreach ($products as $product)@include('shop.partials.product-card', ['product' => $product])@endforeach</div>@endif
        @if ($products->hasPages())<nav class="collection-pagination" aria-label="Search result pages"><span class="pagination-context">Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}</span><div class="pagination-actions">@if ($products->onFirstPage())<span class="pagination-disabled">← Previous</span>@else<a href="{{ $products->previousPageUrl() }}">← Previous</a>@endif<span class="pagination-page">{{ $products->currentPage() }} / {{ $products->lastPage() }}</span>@if ($products->hasMorePages())<a class="pagination-next" href="{{ $products->nextPageUrl() }}">Next <span>→</span></a>@else<span class="pagination-disabled">Next →</span>@endif</div></nav>@endif
    </main>
    @include('shop.partials.site-footer')
</body></html>
