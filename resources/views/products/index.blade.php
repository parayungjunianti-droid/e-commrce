@extends('layouts.app')

@section('title', 'Produk · Sulapa')

@section('content')
    <div class="shell">
        <header class="page-head">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep">/</span>
                <span>Produk</span>
            </nav>
            <h1>Katalog</h1>
            <p>Biji sangrai, kantong drip, dan alat seduh yang dikirim dari Palopo. Berat tiap produk dipakai langsung untuk menghitung ongkos kirim.</p>
        </header>

        <form method="GET" action="{{ route('products.index') }}" class="catalog-bar">
            <div class="filter-tabs">
                <a href="{{ route('products.index', array_filter(['q' => $filters['q'] ?? null, 'urut' => $filters['urut'] ?? null])) }}"
                   class="{{ empty($filters['kategori']) ? 'is-active' : '' }}">Semua</a>
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', array_filter(['kategori' => $category->slug, 'q' => $filters['q'] ?? null, 'urut' => $filters['urut'] ?? null])) }}"
                       class="{{ ($filters['kategori'] ?? null) === $category->slug ? 'is-active' : '' }}">
                        {{ $category->name }}
                        <span class="meta">{{ $category->products_count }}</span>
                    </a>
                @endforeach
            </div>

            <div class="search-field">
                <x-icon name="search" :size="16" />
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Cari kopi atau asal" aria-label="Cari produk">
                @if (! empty($filters['kategori']))
                    <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                @endif
            </div>

            <select name="urut" class="form-select catalog-sort" aria-label="Urutkan produk" onchange="this.form.submit()">
                <option value="baru" @selected(($filters['urut'] ?? 'baru') === 'baru')>Terbaru</option>
                <option value="harga-rendah" @selected(($filters['urut'] ?? '') === 'harga-rendah')>Harga terendah</option>
                <option value="harga-tinggi" @selected(($filters['urut'] ?? '') === 'harga-tinggi')>Harga tertinggi</option>
                <option value="nama" @selected(($filters['urut'] ?? '') === 'nama')>Nama A–Z</option>
            </select>

            <button type="submit" class="btn btn-outline-ink btn-sm">Terapkan</button>
        </form>

        @if ($products->isEmpty())
            <div class="empty-state">
                <x-icon name="search" :size="22" class="mb-2" />
                <p class="mb-1">Tidak ada produk yang cocok dengan pencarian itu.</p>
                <a href="{{ route('products.index') }}">Tampilkan semua produk</a>
            </div>
        @else
            <div class="product-grid">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
                <span class="meta">{{ $products->total() }} produk · halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
