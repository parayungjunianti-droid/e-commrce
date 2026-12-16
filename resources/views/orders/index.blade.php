@extends('layouts.app')

@section('title', 'Pesanan saya · Sulapa')

@section('content')
    <div class="shell">
        <header class="page-head">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep">/</span>
                <span>Pesanan</span>
            </nav>
            <h1>Pesanan saya</h1>
            <p>Semua pesanan yang dibuat dengan akun {{ auth()->user()->email }}.</p>
        </header>

        @if ($orders->isEmpty())
            <div class="empty-state">
                <x-icon name="receipt" :size="24" class="mb-2" />
                <p class="mb-1">Belum ada pesanan.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">Pilih kopi</a>
            </div>
        @else
            <div class="table-panel">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Resi</th>
                        <th class="num">Total</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>
                                <div class="fw-medium mono">{{ $order->code }}</div>
                                <span class="meta">{{ $order->items->sum('quantity') }} item · {{ $order->courier_service }}</span>
                            </td>
                            <td class="meta">{{ $order->created_at->translatedFormat('j M Y') }}</td>
                            <td><x-status :status="$order->status" /></td>
                            <td class="awb">
                                @if ($order->shipment)
                                    {{ $order->shipment->tracking_number }}
                                @else
                                    <span class="text-muted-soft">Belum terbit</span>
                                @endif
                            </td>
                            <td class="num"><x-money :amount="$order->total" /></td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-quiet btn-sm">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
