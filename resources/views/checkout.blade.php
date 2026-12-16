@extends('layouts.app')

@section('title', 'Checkout · Sulapa')

@section('content')
    <div class="shell">
        <header class="page-head">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('cart.index') }}">Keranjang</a>
                <span class="sep">/</span>
                <span>Checkout</span>
            </nav>
            <h1>Checkout</h1>
            <p>Lengkapi alamat penerima. Tarif kurir diambil dari endpoint <span class="mono">/api/v1/shipping/rates</span>, dan pesanan dikirim ke <span class="mono">/api/v1/orders</span>.</p>
        </header>

        <form
            data-checkout-form
            data-weight="{{ $weight }}"
            data-subtotal="{{ $subtotal }}"
            data-items='@json($items->map(fn ($item) => ["product_id" => $item["product"]->id, "quantity" => $item["quantity"]])->values())'
            data-rates-url="{{ route('api.shipping.rates') }}"
            data-orders-url="{{ route('api.orders.store') }}"
            data-success-base="/pesanan"
            novalidate
        >
            <div class="cart-layout">
                <div class="d-grid gap-3">
                    <div class="panel">
                        <div class="panel-head">
                            <h2>Alamat penerima</h2>
                            <span class="meta">{{ $user->email }}</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="recipient_name">Nama penerima</label>
                                <input type="text" class="form-control" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required>
                                <span class="invalid-feedback d-block" data-field-error="recipient_name"></span>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="recipient_phone">Nomor telepon</label>
                                <input type="tel" class="form-control" id="recipient_phone" name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}" placeholder="081234567890" required>
                                <span class="invalid-feedback d-block" data-field-error="recipient_phone"></span>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="address">Alamat lengkap</label>
                                <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $user->address) }}" placeholder="Jalan, nomor rumah, patokan" required>
                                <span class="invalid-feedback d-block" data-field-error="address"></span>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="city">Kota / kabupaten</label>
                                <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $user->city) }}" required>
                                <span class="invalid-feedback d-block" data-field-error="city"></span>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="postal_code">Kode pos</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" inputmode="numeric" maxlength="5" placeholder="91921" required>
                                <span class="invalid-feedback d-block" data-field-error="postal_code"></span>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="notes">Catatan untuk penjual <span class="text-muted-soft">(opsional)</span></label>
                                <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Contoh: titip di pos keamanan bila tidak ada orang">{{ old('notes') }}</textarea>
                                <span class="invalid-feedback d-block" data-field-error="notes"></span>
                            </div>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel-head">
                            <h2>Layanan pengiriman</h2>
                            <span class="meta">berat {{ number_format($weight, 0, ',', '.') }} g</span>
                        </div>

                        <div class="d-grid gap-2" data-courier-options>
                            <div class="meta">Menghitung ongkos kirim…</div>
                        </div>
                        <span class="invalid-feedback d-block" data-field-error="courier_service"></span>
                        <span class="invalid-feedback d-block" data-field-error="items"></span>
                    </div>

                    <div class="panel">
                        <div class="panel-head">
                            <h2>Pembayaran</h2>
                        </div>
                        <div class="d-grid gap-2">
                            <label class="courier-option is-selected">
                                <input class="form-check-input" type="radio" name="payment_method" value="transfer" checked>
                                <span>
                                    <span class="courier-name">Transfer bank</span>
                                    <span class="courier-meta d-block">Instruksi pembayaran muncul di halaman pesanan</span>
                                </span>
                            </label>
                            <label class="courier-option">
                                <input class="form-check-input" type="radio" name="payment_method" value="cod">
                                <span>
                                    <span class="courier-name">Bayar di tempat</span>
                                    <span class="courier-meta d-block">Pesanan langsung diproses setelah dikonfirmasi admin</span>
                                </span>
                            </label>
                        </div>
                        <span class="invalid-feedback d-block" data-field-error="payment_method"></span>
                    </div>
                </div>

                <aside class="panel">
                    <div class="panel-head">
                        <h2>Ringkasan pesanan</h2>
                        <a href="{{ route('cart.index') }}" class="meta">Ubah</a>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        @foreach ($items as $item)
                            <div class="d-flex justify-content-between gap-3" style="font-size: 13.5px">
                                <span>{{ $item['quantity'] }} × {{ $item['product']->name }}</span>
                                <span class="mono"><x-money :amount="$item['line_total']" /></span>
                            </div>
                        @endforeach
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span class="amount"><x-money :amount="$subtotal" /></span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos kirim</span>
                        <span class="amount mono" data-shipping-cost>Pilih layanan</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="amount mono" data-order-total><x-money :amount="$subtotal" /></span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">
                        Buat pesanan
                        <x-icon name="arrow-right" :size="16" />
                    </button>

                    <div class="notice mt-3" style="font-size: 12px">
                        <span class="mono">POST /api/v1/orders</span><br>
                        Klien mengirim item, alamat, dan layanan kurir. Server menghitung ulang harga, berat, dan stok sebelum menyimpan.
                    </div>
                </aside>
            </div>
        </form>
    </div>
@endsection
