<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="theme-color" content="#faf9f6">
    <title>{{ $page['title'] }} — Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="customer-shop storefront-page" id="top">
    @include('shop.partials.site-header')
    <main class="store-page-main info-page-main">
        <a class="info-back-link" href="{{ route('home') }}">← Back to Atelier</a>
        <div class="info-page-heading"><p class="store-eyebrow">ATELIER · {{ strtoupper(str_replace('-', ' ', $slug)) }}</p><h1>{{ $page['title'] }}</h1><p>{{ $page['intro'] }}</p></div>
        <div class="info-page-sections">@foreach ($page['sections'] as $section)<section id="{{ $section['id'] ?? '' }}"><h2>{{ $section['title'] }}</h2><p>{{ $section['body'] }}</p></section>@endforeach</div>
    </main>
    @include('shop.partials.site-footer')
</body>
</html>
