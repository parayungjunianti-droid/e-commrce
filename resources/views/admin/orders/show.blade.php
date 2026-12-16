@extends('layouts.admin')

@section('title', $order->code)
@section('subtitle', 'Dibuat '.$order->created_at->translatedFormat('j F Y, H:i'))

@section('actions')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-ink btn-sm">
        <x-icon name="chevron-left" :size="15" />
        Semua pesanan
    </a>
@endsection

@section('content')
    <div class="two-col">
        <div class="d-grid gap-3">
            <div class="panel">
                <div class="panel-head">
                    <h2>Item pesanan</h2>
                    <x-status :status="$order->status" />
                </div>

                @foreach ($order->items as $item)
                    <div class="cart-line">
                        <div class="cart-thumb">
                            @if ($item->product)
                                <x-product-pack :product="$item->product" />
                            @else
                                <x-icon name="package" :size="20" />
                            @endif
                        </div>
                        <div>
                            <h3>{{ $item->product_name }}</h3>
                            <span class="meta">{{ $item->quantity }} × <x-money :amount="$item->unit_price" /> · {{ $item->weight_grams }} g</span>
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
                    <span>Ongkir {{ $order->courier_service }}</span>
                    <span class="amount"><x-money :amount="$order->shipping_cost" /></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span class="amount"><x-money :amount="$order->total" /></span>
                </div>
            </div>

            @if ($order->shipment)
                <div class="panel">
                    <div class="panel-head">
                        <h2>Pengiriman</h2>
                        <x-status :status="$order->shipment->status" />
                    </div>

                    <dl class="detail-list mb-3">
                        <div class="detail-row">
                            <dt>Nomor resi</dt>
                            <dd class="mono">{{ $order->shipment->tracking_number }}</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Layanan</dt>
                            <dd>{{ $order->shipment->service_code }} · {{ number_format($order->shipment->weight_grams, 0, ',', '.') }} g</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Diminta</dt>
                            <dd>{{ $order->shipment->requested_at?->translatedFormat('j M Y, H:i') }}</dd>
                        </div>
                    </dl>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a href="{{ route('admin.shipments.show', $order->shipment) }}" class="btn btn-outline-ink btn-sm">Buka pengiriman</a>
                        <a href="{{ route('admin.shipments.label', $order->shipment) }}" class="btn btn-quiet btn-sm">
                            <x-icon name="printer" :size="14" /> Label
                        </a>
                        @if ($order->shipment->status !== \App\Enums\ShipmentStatus::Delivered && $order->shipment->status !== \App\Enums\ShipmentStatus::Cancelled)
                            <button type="button" class="btn btn-outline-ink btn-sm" data-simulate-scan="{{ $order->shipment->tracking_number }}">
                                <x-icon name="refresh" :size="14" /> Simulasi scan
                            </button>
                        @endif
                        @if ($order->shipment->isCancellable())
                            <button type="button" class="btn btn-quiet btn-sm text-danger" data-cancel-shipment="{{ $order->shipment->tracking_number }}">
                                Batalkan pengiriman
                            </button>
                        @endif
                    </div>

                    <x-tracking-timeline :shipment="$order->shipment" />
                </div>
            @elseif ($order->status === \App\Enums\OrderStatus::Paid)
                <div class="panel">
                    <div class="panel-head"><h2>Pengiriman</h2></div>
                    <p style="font-size: 14px">Pesanan sudah dibayar dan siap dibuatkan permintaan pengiriman.</p>
                    <button type="button" class="btn btn-primary" data-create-shipment="{{ $order->id }}">
                        <x-icon name="truck" :size="16" />
                        Buat permintaan pengiriman
                    </button>
                </div>
            @endif
        </div>

        <div class="d-grid gap-3">
            <div class="panel">
                <div class="panel-head">
                    <h2>Penerima</h2>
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
                        <dd>{{ $order->address }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Kota</dt>
                        <dd>{{ $order->city }} {{ $order->postal_code }}</dd>
                    </div>
                    @if ($order->notes)
                        <div class="detail-row">
                            <dt>Catatan</dt>
                            <dd>{{ $order->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h2>Pembayaran</h2>
                </div>
                <dl class="detail-list">
                    <div class="detail-row">
                        <dt>Metode</dt>
                        <dd>{{ $order->payment_method === 'cod' ? 'Bayar di tempat' : 'Transfer bank' }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Dibayar</dt>
                        <dd>{{ $order->paid_at?->translatedFormat('j M Y, H:i') ?? 'Belum' }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Akun</dt>
                        <dd>{{ $order->user?->email ?? '—' }}</dd>
                    </div>
                </dl>

                <div class="d-grid gap-2 mt-3">
                    @if ($order->status === \App\Enums\OrderStatus::Pending)
                        <button type="button" class="btn btn-primary btn-sm" data-pay-order="{{ $order->id }}">Tandai dibayar</button>
                    @endif
                    @if ($order->status->isCancellable())
                        <button type="button" class="btn btn-outline-ink btn-sm" data-admin-cancel-order="{{ $order->id }}">Batalkan pesanan</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
