@extends('layouts.admin')

@section('title', $shipment->tracking_number)
@section('subtitle', 'Pesanan '.$shipment->order->code.' · '.$shipment->status->label())

@section('actions')
    <a href="{{ route('admin.shipments.index') }}" class="btn btn-outline-ink btn-sm">
        <x-icon name="chevron-left" :size="15" />
        Semua pengiriman
    </a>
    <a href="{{ route('admin.shipments.label', $shipment) }}" class="btn btn-primary btn-sm">
        <x-icon name="printer" :size="15" />
        Cetak label
    </a>
@endsection

@section('content')
    <div class="two-col">
        <div class="d-grid gap-3">
            <div class="panel">
                <div class="panel-head">
                    <div>
                        <span class="meta">Nomor resi</span>
                        <h2 class="mono" style="font-size: 22px; letter-spacing: .05em">{{ $shipment->tracking_number }}</h2>
                    </div>
                    <x-status :status="$shipment->status" />
                </div>

                <x-tracking-timeline :shipment="$shipment" />
            </div>
        </div>

        <div class="d-grid gap-3">
            <div class="panel">
                <div class="panel-head"><h2>Ringkasan</h2></div>
                <dl class="detail-list">
                    <div class="detail-row">
                        <dt>Layanan</dt>
                        <dd>{{ $shipment->service_code }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Berat</dt>
                        <dd class="mono">{{ number_format($shipment->weight_grams, 0, ',', '.') }} g</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Ongkir</dt>
                        <dd><x-money :amount="$shipment->shipping_cost" /></dd>
                    </div>
                    <div class="detail-row">
                        <dt>Diminta</dt>
                        <dd>{{ $shipment->requested_at?->translatedFormat('j M Y, H:i') }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Diterima</dt>
                        <dd>{{ $shipment->delivered_at?->translatedFormat('j M Y, H:i') ?? '—' }}</dd>
                    </div>
                    @if ($shipment->cancel_reason)
                        <div class="detail-row">
                            <dt>Alasan batal</dt>
                            <dd>{{ $shipment->cancel_reason }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="d-grid gap-2 mt-3">
                    @if (! in_array($shipment->status, [\App\Enums\ShipmentStatus::Delivered, \App\Enums\ShipmentStatus::Cancelled], true))
                        <button type="button" class="btn btn-primary btn-sm" data-simulate-scan="{{ $shipment->tracking_number }}">
                            <x-icon name="refresh" :size="14" />
                            Simulasi scan berikutnya
                        </button>
                    @endif
                    @if ($shipment->isCancellable())
                        <button type="button" class="btn btn-outline-ink btn-sm" data-cancel-shipment="{{ $shipment->tracking_number }}">
                            Batalkan pengiriman
                        </button>
                    @endif
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h2>Tujuan</h2></div>
                <dl class="detail-list">
                    <div class="detail-row">
                        <dt>Penerima</dt>
                        <dd>{{ $shipment->order->recipient_name }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Telepon</dt>
                        <dd class="mono">{{ $shipment->order->recipient_phone }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Alamat</dt>
                        <dd>{{ $shipment->order->address }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Kota</dt>
                        <dd>{{ $shipment->order->city }} {{ $shipment->order->postal_code }}</dd>
                    </div>
                </dl>
                <a href="{{ route('admin.orders.show', $shipment->order) }}" class="btn btn-quiet btn-sm mt-2">
                    Lihat pesanan
                    <x-icon name="arrow-right" :size="14" />
                </a>
            </div>
        </div>
    </div>
@endsection
