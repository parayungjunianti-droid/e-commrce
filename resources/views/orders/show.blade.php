@extends('layouts.app')

@section('title', 'Pesanan '.$order->code.' · Sulapa')

@section('content')
    <div class="shell">
        <header class="page-head">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep">/</span>
                <a href="{{ route('orders.index') }}">Pesanan</a>
                <span class="sep">/</span>
                <span>{{ $order->code }}</span>
            </nav>
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
                <div>
                    <h1 style="margin-bottom: 6px">{{ $order->code }}</h1>
                    <p>Dibuat {{ $order->created_at->translatedFormat('j F Y, H:i') }} · {{ $order->payment_method === 'cod' ? 'Bayar di tempat' : 'Transfer bank' }}</p>
                </div>
                <x-status :status="$order->status" />
            </div>
        </header>

        <div class="cart-layout">
            <div class="d-grid gap-3">
                <div class="panel">
                    <div class="panel-head">
                        <h2>Isi pesanan</h2>
                        <span class="meta">{{ $order->items->sum('quantity') }} item</span>
                    </div>

                    @foreach ($order->items as $item)
                        <div class="cart-line">
                            <div class="cart-thumb">
                                @if ($item->product)
                                    <x-product-pack :product="$item->product" />
                                @else
                                    <x-icon name="package" :size="22" />
                                @endif
                            </div>
                            <div>
                                <h3>{{ $item->product_name }}</h3>
                                <span class="meta">{{ $item->quantity }} × <x-money :amount="$item->unit_price" /> · {{ $item->weight_grams }} g / unit</span>
                            </div>
                            <div class="cart-line-actions">
                                <span class="amount"><x-money :amount="$item->line_total" /></span>
                            </div>
                        </div>
                    @endforeach

                    <div class="summary-row mt-2">
                        <span>Subtotal</span>
                        <span class="amount"><x-money :amount="$order->subtotal" /></span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos kirim {{ $order->courier_service }}</span>
                        <span class="amount"><x-money :amount="$order->shipping_cost" /></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="amount"><x-money :amount="$order->total" /></span>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <h2>Alamat penerima</h2>
                    </div>
                    <dl class="detail-list">
                        <div class="detail-row">
                            <dt>Nama</dt>
                            <dd>{{ $order->recipient_name }}</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Telepon</dt>
                            <dd class="mono">{{ $order->recipient_phone }}</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Alamat</dt>
                            <dd>{{ $order->address }}, {{ $order->city }} {{ $order->postal_code }}</dd>
                        </div>
                        @if ($order->notes)
                            <div class="detail-row">
                                <dt>Catatan</dt>
                                <dd>{{ $order->notes }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <aside class="d-grid gap-3">
                <div class="panel">
                    <div class="panel-head">
                        <h2>Status pesanan</h2>
                        <x-status :status="$order->status" />
                    </div>

                    @if ($order->status === \App\Enums\OrderStatus::Pending)
                        <div class="notice mb-3">
                            <span class="mono">Menunggu pembayaran</span><br>
                            Mode demo: tombol di bawah menandai pesanan sebagai dibayar lewat <span class="mono">POST /api/v1/orders/{{ $order->id }}/pay</span>.
                        </div>
                        <button type="button" class="btn btn-primary w-100" data-pay-order="{{ $order->id }}">
                            <x-icon name="card" :size="16" />
                            Konfirmasi pembayaran
                        </button>
                    @elseif ($order->status === \App\Enums\OrderStatus::Paid)
                        <p style="font-size: 14px; margin-bottom: 12px">Pembayaran diterima. Admin akan membuat permintaan pengiriman dari dasbor toko.</p>
                    @elseif ($order->status === \App\Enums\OrderStatus::Shipped)
                        <p style="font-size: 14px; margin-bottom: 12px">Paket sedang dalam perjalanan. Pantau riwayat di bawah.</p>
                    @elseif ($order->status === \App\Enums\OrderStatus::Delivered)
                        <p style="font-size: 14px; margin-bottom: 12px">Paket sudah diterima. Terima kasih sudah memesan langsung dari Palopo.</p>
                    @else
                        <p style="font-size: 14px; margin-bottom: 12px">Pesanan dibatalkan. Stok produk sudah dikembalikan.</p>
                    @endif

                    @if ($order->status->isCancellable())
                        <button type="button" class="btn btn-outline-ink w-100 mt-2" data-cancel-order="{{ $order->id }}">
                            Batalkan pesanan
                        </button>
                    @endif

                    @if ($order->paid_at)
                        <div class="meta mt-3">Dibayar {{ $order->paid_at->translatedFormat('j M Y, H:i') }}</div>
                    @endif
                </div>

                @if ($order->shipment)
                    <div class="panel">
                        <div class="panel-head">
                            <h2>Pengiriman</h2>
                            <x-status :status="$order->shipment->status" />
                        </div>

                        <span class="meta">Nomor resi</span>
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <span class="mono" style="font-size: 15px; letter-spacing: .04em">{{ $order->shipment->tracking_number }}</span>
                            <a href="{{ route('tracking.show', $order->shipment) }}" class="btn btn-quiet btn-sm">
                                Halaman lacak
                                <x-icon name="arrow-up-right" :size="14" />
                            </a>
                        </div>

                        <x-tracking-timeline :shipment="$order->shipment" />
                    </div>
                @else
                    <div class="panel">
                        <div class="panel-head">
                            <h2>Pengiriman</h2>
                        </div>
                        <p style="font-size: 14px; margin: 0">Nomor resi belum terbit. Setelah admin membuat permintaan pengiriman, nomor resi dan label muncul di sini.</p>
                    </div>
                @endif

                <div class="panel">
                    <span class="meta">Integrasi</span>
                    <p style="font-size: 12.5px; margin: 4px 0 0">Data pesanan ini dibaca dari <span class="mono">GET /api/v1/orders/{{ $order->id }}</span>. Perubahan status dikirim sebagai JSON dari API yang sama.</p>
                </div>
            </aside>
        </div>
    </div>
@endsection
