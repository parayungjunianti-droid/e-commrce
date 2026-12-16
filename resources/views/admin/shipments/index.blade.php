@extends('layouts.admin')

@section('title', 'Pengiriman')
@section('subtitle', 'Permintaan resi dan status dari webhook kurir')

@section('content')
    <form method="GET" action="{{ route('admin.shipments.index') }}" class="filter-bar">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nomor resi atau kode pesanan" aria-label="Cari pengiriman">
        <select name="status" class="form-select" aria-label="Filter status" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (\App\Enums\ShipmentStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-ink btn-sm">Terapkan</button>
        @if (request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.shipments.index') }}" class="btn btn-quiet btn-sm">Reset</a>
        @endif
    </form>

    <div class="table-panel">
        <div class="table-panel-head">
            <h2>{{ $shipments->total() }} pengiriman</h2>
            <span class="meta">Halaman {{ $shipments->currentPage() }} / {{ $shipments->lastPage() }}</span>
        </div>

        @if ($shipments->isEmpty())
            <div class="p-4 text-center text-muted-soft">Belum ada pengiriman untuk filter ini.</div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Resi</th>
                        <th>Pesanan</th>
                        <th>Tujuan</th>
                        <th>Status</th>
                        <th>Scan terakhir</th>
                        <th class="num">Ongkir</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($shipments as $shipment)
                        <tr>
                            <td>
                                <span class="awb">{{ $shipment->tracking_number }}</span>
                                <div class="meta">{{ $shipment->service_code }} · {{ number_format($shipment->weight_grams, 0, ',', '.') }} g</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $shipment->order) }}" class="mono" style="font-size: 12px">{{ $shipment->order->code }}</a>
                                <div class="meta">{{ $shipment->order->recipient_name }}</div>
                            </td>
                            <td>{{ $shipment->order->city }}<div class="meta">{{ $shipment->order->postal_code }}</div></td>
                            <td><x-status :status="$shipment->status" /></td>
                            <td class="meta">{{ $shipment->tracks->first()?->occurred_at?->translatedFormat('j M, H:i') ?? '—' }}</td>
                            <td class="num"><x-money :amount="$shipment->shipping_cost" /></td>
                            <td class="text-end">
                                <div class="row-actions">
                                    <a href="{{ route('admin.shipments.show', $shipment) }}" class="btn btn-quiet">Detail</a>
                                    <a href="{{ route('admin.shipments.label', $shipment) }}" class="btn btn-outline-ink">Label</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">{{ $shipments->links() }}</div>
@endsection
