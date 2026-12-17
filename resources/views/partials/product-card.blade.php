<article class="product-card reveal">
    <div class="product-media">
        @if (!empty($product['tag']))
            <span class="product-tag {{ in_array($product['tag'], ['Bestseller', 'New']) ? 'gold' : '' }}">{{ $product['tag'] }}</span>
        @endif
        <img src="{{ asset($product['images'][0]) }}" alt="{{ $product['name'] }} — handcrafted candle by Crafts by Onele" loading="lazy" decoding="async">
    </div>
    <div class="product-info">
        <span class="product-cat">{{ $product['category'] }}</span>
        <h3>{{ $product['name'] }}</h3>
        <p class="product-desc">{{ $product['short'] }}</p>
        <div class="product-meta">
            <span class="product-price">
                @if (($product['price'] ?? 0) > 0)
                    R{{ number_format($product['price']) }}
                @else
                    <span class="serif-italic" style="font-size:1.12rem;font-weight:500;color:var(--amber)">Price on enquiry</span>
                @endif
            </span>
            <button class="view-details" type="button" data-open-product="{{ $product['id'] }}">View Details <span aria-hidden="true">→</span></button>
        </div>
    </div>
</article>
