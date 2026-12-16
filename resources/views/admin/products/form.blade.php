@extends('layouts.admin')

@section('title', $product->exists ? 'Sunting produk' : 'Produk baru')
@section('subtitle', $product->exists ? $product->name : 'Tambahkan item ke katalog toko')

@section('actions')
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-ink btn-sm">
        <x-icon name="chevron-left" :size="15" />
        Kembali
    </a>
@endsection

@section('content')
    <form method="POST"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists)
            @method('PATCH')
        @endif

        <div class="two-col">
            <div class="d-grid gap-3">
                <div class="panel">
                    <div class="panel-head">
                        <h2>Informasi produk</h2>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label" for="name">Nama produk</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="sku">SKU</label>
                            <input type="text" class="form-control mono @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="SLP-001" required>
                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="category_id">Kategori</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="tone">Warna kemasan</label>
                            <select class="form-select @error('tone') is-invalid @enderror" id="tone" name="tone" required>
                                @foreach (['clay' => 'Tanah liat', 'moss' => 'Lumut', 'sand' => 'Pasir', 'ember' => 'Bara', 'ink' => 'Tinta'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('tone', $product->tone ?? 'clay') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('tone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="description">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="origin">Asal</label>
                            <input type="text" class="form-control @error('origin') is-invalid @enderror" id="origin" name="origin" value="{{ old('origin', $product->origin) }}" placeholder="Sesean">
                            @error('origin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="roast">Tingkat sangrai</label>
                            <input type="text" class="form-control @error('roast') is-invalid @enderror" id="roast" name="roast" value="{{ old('roast', $product->roast) }}" placeholder="Medium">
                            @error('roast')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="notes">Catatan rasa</label>
                            <input type="text" class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" value="{{ old('notes', $product->notes) }}" placeholder="Gula aren, jeruk">
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <h2>Harga &amp; stok</h2>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="price">Harga (Rp)</label>
                            <input type="number" class="form-control mono @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}" min="1000" step="500" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="weight_grams">Berat (gram)</label>
                            <input type="number" class="form-control mono @error('weight_grams') is-invalid @enderror" id="weight_grams" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams) }}" min="50" step="10" required>
                            @error('weight_grams')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="stock">Stok</label>
                            <input type="number" class="form-control mono @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <label class="d-flex align-items-center gap-2 mt-3" style="font-size: 13.5px">
                        <input class="form-check-input mt-0" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
                        Tampilkan sebagai pilihan utama di beranda
                    </label>
                </div>
            </div>

            <div class="d-grid gap-3">
                <div class="panel">
                    <div class="panel-head">
                        <h2>Pratinjau kemasan</h2>
                    </div>
                    <div class="product-visual" style="height: 300px">
                        <x-product-pack :product="$product->exists ? $product : new \App\Models\Product([
                            'name' => 'Pratinjau',
                            'slug' => 'pratinjau',
                            'tone' => 'clay',
                            'origin' => 'Sesean',
                            'weight_grams' => 250,
                        ])" />
                    </div>
                    <p class="meta mt-3 mb-0">Warna kemasan mengikuti pilihan tone. Pratinjau memakai data tersimpan.</p>
                </div>

                <div class="panel">
                    <button type="submit" class="btn btn-primary w-100">
                        {{ $product->exists ? 'Simpan perubahan' : 'Tambahkan produk' }}
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-quiet w-100 mt-2">Batal</a>
                </div>
            </div>
        </div>
    </form>
@endsection
