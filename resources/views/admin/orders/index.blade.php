@extends('layouts.admin')

@section('title', 'Pesanan')
@section('subtitle', 'Semua pesanan dari toko dan API')

@section('content')
    <form method="GET" action="{{ route('admin.orders.index') }}" class="filter-bar">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Kode pesanan atau penerima" aria-label="Cari pesanan">
        <select name="status" class="form-select" aria-label="Filter status" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (\App\Enums\OrderStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-ink btn-sm">Terapkan</button>
        @if (request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.orders.index') }}" class="btn btn-quiet btn-sm">Reset</a>
        @endif
    </form>

    <div class="table-panel">
        <div class="table-panel-head">
            <h2>{{ $orders->total() }} pesanan</h2>
            <span class="meta">Halaman {{ $orders->currentPage() }} / {{ $orders->lastPage() }}</span>
        </div>

        @if ($orders->isEmpty())
            <div class="p-4 text-center text-muted-soft">Tidak ada pesanan untuk filter ini.</div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Penerima</th>
                        <th>Status</th>
                        <th>Layanan</th>
                        <th>Resi</th>
                        <th class="num">Total</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>
                                <span class="mono fw-medium">{{ $order->code }}</span>
                                <div class="meta">{{ $order->created_at->translatedFormat('j M Y, H:i') }}</div>
                            </td>
                            <td>
                                {{ $order->recipient_name }}
                                <div class="meta">{{ $order->city }} · {{ $order->items->sum('quantity') }} item</div>
                            </td>
                            <td><x-status :status="$order->status" /></td>
                            <td class="mono" style="font-size: 12px">{{ $order->courier_service }}</td>
                            <td class="awb">
                                @if ($order->shipment)
                                    <a href="{{ route('admin.shipments.show', $order->shipment) }}">{{ $order->shipment->tracking_number }}</a>
                                @elseif ($order->status === \App\Enums\OrderStatus::Paid)
                                    <button type="button" class="btn btn-outline-ink btn-sm" data-create-shipment="{{ $order->id }}">Buat resi</button>
                                @else
                                    <span class="text-muted-soft">—</span>
                                @endif
                            </td>
                            <td class="num"><x-money :amount="$order->total" /></td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-quiet btn-sm">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">{{ $orders->links() }}</div>
@endsection
