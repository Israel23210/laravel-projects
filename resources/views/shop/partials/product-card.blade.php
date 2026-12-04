<article class="product-card" data-product-card="{{ $product->id }}">
    <div class="product-image-wrap"><a class="product-image-link" href="{{ route('product.show', $product->slug) }}"><img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"></a><span class="product-tag">ATELIER PICK</span>
        @unless ($hideWishlistButton ?? false)
            @auth
                <form method="POST" action="{{ route('wishlist.store', $product) }}" class="wishlist-card-form">@csrf<button type="submit" aria-label="Save {{ $product->name }} to wishlist" title="Save to wishlist">♡</button></form>
            @else
                <a class="wishlist-card-button" href="{{ route('login') }}" aria-label="Log in to save {{ $product->name }} to wishlist" title="Log in to save">♡</a>
            @endauth
        @endunless
    </div>
    <div class="product-info"><div><h3><a class="product-name-link" href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a></h3><p>{{ $product->description }}</p></div><span class="product-price">₦{{ number_format($product->price) }}</span></div>
    <form method="POST" action="{{ route('cart.items.store') }}" class="add-cart-form" data-cart-add>
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <button type="submit" data-add-cart-button>Add to cart <span>+</span></button>
    </form>
</article>
