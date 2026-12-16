@extends('layouts.app')

@section('title', 'Keranjang · Sulapa')

@section('content')
    <div class="shell">
        <header class="page-head">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep">/</span>
                <span>Keranjang</span>
            </nav>
            <h1>Keranjang</h1>
            <p>Periksa jumlah dan berat paket. Ongkos kirim dihitung dari total berat saat checkout.</p>
        </header>

        @if ($items->isEmpty())
            <div class="empty-state">
                <x-icon name="bag" :size="24" class="mb-2" />
                <p class="mb-1">Keranjang masih kosong.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">Mulai belanja</a>
            </div>
        @else
            <div class="cart-layout">
                <div class="panel">
                    <div class="panel-head">
                        <h2>{{ $items->sum('quantity') }} item</h2>
                        <span class="meta">{{ number_format($weight, 0, ',', '.') }} g total</span>
                    </div>

                    @foreach ($items as $item)
                        <div class="cart-line">
                            <a href="{{ route('products.show', $item['product']) }}" class="cart-thumb">
                                <x-product-pack :product="$item['product']" />
                            </a>
                            <div>
                                <h3><a href="{{ route('products.show', $item['product']) }}" style="color: inherit">{{ $item['product']->name }}</a></h3>
                                <span class="meta">{{ $item['product']->weight_grams }} g · <x-money :amount="$item['product']->price" /> / unit</span>
                            </div>
                            <div class="cart-line-actions">
                                <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="{{ min(20, $item['product']->stock) }}" class="form-control qty-input" aria-label="Jumlah {{ $item['product']->name }}">
                                    <button type="submit" class="btn btn-quiet btn-sm">Perbarui</button>
                                </form>
                                <span class="amount"><x-money :amount="$item['line_total']" /></span>
                                <form method="POST" action="{{ route('cart.destroy', $item['product']) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-quiet btn-icon" aria-label="Hapus {{ $item['product']->name }}">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="panel">
                    <div class="panel-head">
                        <h2>Ringkasan</h2>
                    </div>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span class="amount"><x-money :amount="$subtotal" /></span>
                    </div>
                    <div class="summary-row">
                        <span>Berat paket</span>
                        <span class="amount mono">{{ number_format($weight, 0, ',', '.') }} g</span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos kirim</span>
                        <span class="amount text-secondary-soft">Dihitung saat checkout</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total sementara</span>
                        <span class="amount"><x-money :amount="$subtotal" /></span>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn btn-primary w-100 mt-3">
                        Lanjut ke checkout
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                    <p class="meta mt-2 mb-0">Butuh akun untuk menyimpan alamat dan melacak pesanan.</p>
                </aside>
            </div>
        @endif
    </div>
@endsection
