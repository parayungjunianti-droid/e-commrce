@extends('layouts.app')

@section('title', $product->name.' · Sulapa')
@section('description', \Illuminate\Support\Str::limit($product->description, 150))

@section('content')
    <div class="shell" style="padding-top: 28px">
        <nav class="breadcrumbs mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="sep">/</span>
            <a href="{{ route('products.index') }}">Produk</a>
            <span class="sep">/</span>
            <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            <span class="sep">/</span>
            <span>{{ $product->name }}</span>
        </nav>

        <div class="pdp">
            <div class="pdp-visual">
                <x-product-pack :product="$product" />
            </div>

            <div>
                <span class="eyebrow">{{ $product->origin ?: $product->category->name }} · {{ $product->roast ?: 'Siap seduh' }}</span>
                <h1>{{ $product->name }}</h1>
                <p class="pdp-lede">{{ $product->description }}</p>

                <dl class="spec-table">
                    <div class="spec-row">
                        <dt>Berat bersih</dt>
                        <dd>{{ $product->weight_grams }} gram</dd>
                    </div>
                    @if ($product->origin)
                        <div class="spec-row">
                            <dt>Asal</dt>
                            <dd>{{ $product->origin }}, Toraja</dd>
                        </div>
                    @endif
                    @if ($product->roast)
                        <div class="spec-row">
                            <dt>Tingkat sangrai</dt>
                            <dd>{{ $product->roast }}</dd>
                        </div>
                    @endif
                    @if ($product->notes)
                        <div class="spec-row">
                            <dt>Catatan rasa</dt>
                            <dd>{{ $product->notes }}</dd>
                        </div>
                    @endif
                    <div class="spec-row">
                        <dt>Kode produk</dt>
                        <dd class="mono">{{ $product->sku }}</dd>
                    </div>
                </dl>

                <div class="buy-box">
                    <div class="buy-price">
                        <span class="amount"><x-money :amount="$product->price" /></span>
                        <span class="meta">/ {{ $product->weight_grams }} g</span>
                    </div>

                    @if ($product->isInStock())
                        <form method="POST" action="{{ route('cart.store', $product) }}">
                            @csrf
                            <div class="buy-row">
                                <input type="number" name="quantity" class="form-control qty-input" value="1" min="1" max="{{ min(20, $product->stock) }}" aria-label="Jumlah">
                                <button type="submit" class="btn btn-primary">
                                    <x-icon name="bag" :size="16" />
                                    Tambah ke keranjang
                                </button>
                            </div>
                        </form>
                        <div class="stock-note">
                            <span class="dot-live"></span>
                            Tersedia {{ $product->stock }} unit · dikemas {{ $product->weight_grams }} g
                        </div>
                    @else
                        <div class="notice notice-danger">Stok sedang habis. Coba produk lain atau kembali pekan depan.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="section">
            <div class="shell">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Satu kategori</span>
                        <h2>Pelengkap dari {{ $product->category->name }}</h2>
                    </div>
                </div>
                <div class="product-grid">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
