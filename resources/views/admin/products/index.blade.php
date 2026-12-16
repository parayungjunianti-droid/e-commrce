@extends('layouts.admin')

@section('title', 'Produk')
@section('subtitle', 'Katalog yang tampil di toko dan dipakai klien API')

@section('actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" :size="15" />
        Produk baru
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.products.index') }}" class="filter-bar">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, SKU, atau asal" aria-label="Cari produk">
        <button type="submit" class="btn btn-outline-ink btn-sm">Cari</button>
        @if (request('q'))
            <a href="{{ route('admin.products.index') }}" class="btn btn-quiet btn-sm">Reset</a>
        @endif
    </form>

    <div class="table-panel">
        <div class="table-panel-head">
            <h2>{{ $products->total() }} produk</h2>
            <span class="meta">Halaman {{ $products->currentPage() }} / {{ $products->lastPage() }}</span>
        </div>

        @if ($products->isEmpty())
            <div class="p-4 text-center">
                <p class="mb-1">Belum ada produk yang cocok.</p>
                <a href="{{ route('admin.products.create') }}">Tambah produk pertama</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Asal</th>
                        <th class="num">Harga</th>
                        <th class="num">Stok</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <div class="table-product">
                                    <span class="table-thumb"><x-product-pack :product="$product" /></span>
                                    <span>
                                        <span class="name d-block">{{ $product->name }}</span>
                                        <span class="meta">{{ $product->sku }} · {{ $product->weight_grams }} g</span>
                                    </span>
                                </div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>{{ $product->origin ?? '—' }}</td>
                            <td class="num"><x-money :amount="$product->price" /></td>
                            <td class="num">
                                {{ $product->stock }}
                                @if ($product->stock === 0)
                                    <span class="chip chip-danger ms-1">Habis</span>
                                @elseif ($product->stock <= 5)
                                    <span class="chip chip-warning ms-1">Tipis</span>
                                @endif
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-quiet" title="Lihat di toko">
                                        <x-icon name="external" :size="14" />
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-ink">
                                        <x-icon name="pencil" :size="14" />
                                        Sunting
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus {{ $product->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-quiet text-danger" title="Hapus">
                                            <x-icon name="trash" :size="14" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">{{ $products->links() }}</div>
@endsection
