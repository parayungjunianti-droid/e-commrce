@props(['product'])

<a class="product-card" href="{{ route('products.show', $product) }}">
    <div class="product-visual">
        <x-product-pack :product="$product" />
        @unless ($product->isInStock())
            <span class="chip chip-muted stock-flag">Stok habis</span>
        @endunless
    </div>
    <div class="product-body">
        <div class="product-kicker">{{ $product->category->name }} · {{ $product->roast ?: 'Siap seduh' }}</div>
        <div class="product-name">{{ $product->name }}</div>
        <p class="product-notes">{{ $product->notes ?: \Illuminate\Support\Str::limit($product->description, 64) }}</p>
        <div class="product-foot">
            <span class="product-price"><x-money :amount="$product->price" /></span>
            <span class="product-weight">{{ $product->weight_grams }} g</span>
        </div>
    </div>
</a>
