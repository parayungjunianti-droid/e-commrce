@php
    $lastScan = $shipment->tracks->max('occurred_at');
@endphp

<div class="tracking-card">
    <div class="tracking-head">
        <div>
            <span class="meta">Nomor resi</span>
            <div class="awb">{{ $shipment->tracking_number }}</div>
            <span class="meta">
                {{ $shipment->service_code }} · {{ number_format($shipment->weight_grams, 0, ',', '.') }} g ·
                tujuan {{ $shipment->order->city }} {{ $shipment->order->postal_code }}
            </span>
        </div>
        <div class="text-lg-end">
            <x-status :status="$shipment->status" data-status-label />
            <div class="meta mt-2">
                Scan terakhir
                <span data-last-update>{{ $lastScan?->translatedFormat('j M Y, H:i') ?? '—' }}</span>
            </div>
            <button type="button" class="btn btn-outline-ink btn-sm mt-2" data-refresh-tracking="{{ $shipment->tracking_number }}">
                <x-icon name="refresh" :size="14" />
                Perbarui status
            </button>
        </div>
    </div>

    <div class="tracking-body">
        <div class="tracking-timeline">
            <x-tracking-timeline :shipment="$shipment" />
        </div>

        <aside class="tracking-meta">
            <dl class="tracking-stats">
                <div>
                    <dt>Layanan</dt>
                    <dd>{{ $shipment->service_code }} — {{ $shipment->status === \App\Enums\ShipmentStatus::Cancelled ? 'dibatalkan' : ($shipment->service_code === 'EXP' ? 'Ekspres' : 'Reguler') }}</dd>
                </div>
                <div>
                    <dt>Berat paket</dt>
                    <dd class="mono">{{ number_format($shipment->weight_grams, 0, ',', '.') }} g</dd>
                </div>
                <div>
                    <dt>Ongkos kirim</dt>
                    <dd><x-money :amount="$shipment->shipping_cost" /></dd>
                </div>
                <div>
                    <dt>Permintaan dibuat</dt>
                    <dd>{{ $shipment->requested_at?->translatedFormat('j M Y, H:i') }}</dd>
                </div>
                @if ($shipment->delivered_at)
                    <div>
                        <dt>Diterima</dt>
                        <dd>{{ $shipment->delivered_at->translatedFormat('j M Y, H:i') }}</dd>
                    </div>
                @endif
                @if ($shipment->cancel_reason)
                    <div>
                        <dt>Alasan batal</dt>
                        <dd>{{ $shipment->cancel_reason }}</dd>
                    </div>
                @endif
            </dl>

            <div class="notice mt-3" style="font-size: 12px">
                Data ini juga tersedia sebagai JSON di <span class="mono">GET /api/v1/tracking/{{ $shipment->tracking_number }}</span>. Tombol perbarui mengambil ulang data dari endpoint tersebut.
            </div>
        </aside>
    </div>
</div>
