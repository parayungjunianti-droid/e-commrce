<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label {{ $shipment->tracking_number }} · Sulapa</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/fonts.css">
    <link rel="stylesheet" href="/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<div class="shell">
    <div class="d-flex justify-content-between align-items-center gap-2 no-print" style="padding: 20px 0">
        <a href="{{ route('admin.shipments.show', $shipment) }}" class="btn btn-outline-ink btn-sm">
            <x-icon name="chevron-left" :size="15" />
            Kembali ke pengiriman
        </a>
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
            <x-icon name="printer" :size="15" />
            Cetak label
        </button>
    </div>

    <div class="print-label">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
            <div class="d-flex align-items-center gap-2">
                <x-brand-mark />
                <span class="brand-word" style="font-size: 22px">sulapa</span>
            </div>
            <div class="text-end">
                <div class="meta">Logistic Cepat</div>
                <div style="font-family: var(--font-mono); font-size: 11px">REG/EXP · {{ $shipment->service_code }}</div>
            </div>
        </div>

        <div style="border-top: 2px solid var(--ink); padding-top: 14px">
            <span class="meta">Nomor resi</span>
            <div class="label-awb">{{ $shipment->tracking_number }}</div>
            <div class="barcode mb-3" aria-hidden="true"></div>
        </div>

        <div class="label-grid">
            <div>
                <dt>Pengirim</dt>
                <dd>{{ config('shipping.origin.name') }}</dd>
                <div style="font-size: 12px; color: #564e44">{{ config('shipping.origin.address') }}</div>
            </div>
            <div>
                <dt>Penerima</dt>
                <dd>{{ $shipment->order->recipient_name }}</dd>
                <div style="font-size: 12px; color: #564e44">{{ $shipment->order->recipient_phone }}</div>
            </div>
            <div style="grid-column: 1 / -1">
                <dt>Alamat tujuan</dt>
                <dd>{{ $shipment->order->address }}, {{ $shipment->order->city }} {{ $shipment->order->postal_code }}</dd>
            </div>
            <div>
                <dt>Berat</dt>
                <dd>{{ number_format($shipment->weight_grams, 0, ',', '.') }} g</dd>
            </div>
            <div>
                <dt>Pesanan</dt>
                <dd class="mono">{{ $shipment->order->code }}</dd>
            </div>
            <div>
                <dt>Dibuat</dt>
                <dd>{{ $shipment->requested_at?->translatedFormat('j M Y, H:i') }}</dd>
            </div>
            <div>
                <dt>Ongkos kirim</dt>
                <dd>Rp {{ \App\Support\Money::number($shipment->shipping_cost) }}</dd>
            </div>
        </div>

        @if ($shipment->order->notes)
            <div style="margin-top: 16px; padding: 10px 12px; border: 1px dashed #b6ac9c; border-radius: 6px; font-size: 12px">
                <strong style="font-family: var(--font-mono); font-size: 10px; letter-spacing: .08em">CATATAN</strong><br>
                {{ $shipment->order->notes }}
            </div>
        @endif

        <div style="margin-top: 18px; border-top: 1px solid #d8d0c2; padding-top: 10px; display: flex; justify-content: space-between; font-family: var(--font-mono); font-size: 10px; color: #857a6c">
            <span>{{ $shipment->tracking_number }}</span>
            <span>sulapa.id</span>
        </div>
    </div>
</div>
</body>
</html>
