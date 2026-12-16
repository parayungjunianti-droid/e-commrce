@extends('layouts.admin')

@section('title', 'Dasbor')
@section('subtitle', 'Penjualan, antrean resi, dan aktivitas kurir hari ini')

@section('actions')
    <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" class="btn btn-outline-ink btn-sm">
        <x-icon name="truck" :size="15" />
        Antrean resi
    </a>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <x-icon name="plus" :size="15" />
        Produk baru
    </a>
@endsection

@section('content')
    @php
        $monthName = now()->translatedFormat('F Y');
    @endphp

    <div class="stat-grid">
        <div class="stat stat-wide">
            <div class="stat-label">Pendapatan dibayar · {{ $monthName }}</div>
            <div class="stat-value lg"><x-money :amount="$revenue" /></div>
            <div class="stat-foot">
                @if ($revenueChange !== null)
                    <span class="change {{ $revenueChange >= 0 ? 'up' : 'down' }}">
                        {{ $revenueChange >= 0 ? '+' : '' }}{{ number_format($revenueChange, 1, ',', '.') }}%
                    </span>
                    <span>dibanding bulan lalu</span>
                @else
                    <span>Belum ada pembanding bulan lalu</span>
                @endif
            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Pesanan bulan ini</div>
            <div class="stat-value">{{ number_format($ordersCount, 0, ',', '.') }}</div>
            <div class="stat-foot">
                @if ($ordersChange !== null)
                    <span class="change {{ $ordersChange >= 0 ? 'up' : 'down' }}">
                        {{ $ordersChange >= 0 ? '+' : '' }}{{ number_format($ordersChange, 1, ',', '.') }}%
                    </span>
                    <span>vs bulan lalu</span>
                @else
                    <span>—</span>
                @endif
            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Paket di jalan</div>
            <div class="stat-value">{{ number_format($inTransitCount, 0, ',', '.') }}</div>
            <div class="stat-foot">
                <span class="dot-live"></span>
                <span>dijemput, transit, menuju penerima</span>
            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Diterima bulan ini</div>
            <div class="stat-value">{{ number_format($deliveredThisMonth, 0, ',', '.') }}</div>
            <div class="stat-foot">
                <span>dari webhook kurir</span>
            </div>
        </div>
    </div>

    <div class="dash-grid">
        <div class="chart-panel">
            <div class="chart-head">
                <div>
                    <h2>Pendapatan 14 hari</h2>
                    <span class="meta">Hanya pesanan yang sudah dibayar</span>
                </div>
                <div class="chart-total">
                    <x-money :amount="$series->sum('value')" />
                    <span>total 14 hari</span>
                </div>
            </div>
            <x-sales-chart :series="$series" />
        </div>

        <div class="queue-panel">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h2>Menunggu resi</h2>
                <span class="chip chip-warning">{{ $needsShipment->count() }}</span>
            </div>

            @if ($needsShipment->isEmpty())
                <div class="queue-empty">Tidak ada pesanan yang menunggu permintaan pengiriman.</div>
            @else
                <ul class="queue-list">
                    @foreach ($needsShipment as $order)
                        <li class="queue-item">
                            <div class="queue-main">
                                <div class="queue-title">{{ $order->recipient_name }} · {{ $order->city }}</div>
                                <div class="queue-meta">{{ $order->code }} · {{ $order->items->sum('quantity') }} item</div>
                            </div>
                            <button type="button" class="btn btn-outline-ink btn-sm" data-create-shipment="{{ $order->id }}">
                                Buat resi
                            </button>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" class="btn btn-quiet btn-sm mt-2 align-self-start">
                    Lihat semua pesanan dibayar
                    <x-icon name="arrow-right" :size="14" />
                </a>
            @endif
        </div>
    </div>

    <div class="two-col">
        <div class="table-panel">
            <div class="table-panel-head">
                <h2>Pesanan terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-quiet btn-sm">Semua pesanan</a>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Penerima</th>
                        <th>Status</th>
                        <th>Resi</th>
                        <th class="num">Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="mono fw-medium">{{ $order->code }}</a>
                                <div class="meta">{{ $order->created_at->translatedFormat('j M, H:i') }}</div>
                            </td>
                            <td>{{ $order->recipient_name }}<div class="meta">{{ $order->city }}</div></td>
                            <td><x-status :status="$order->status" /></td>
                            <td class="awb">{{ $order->shipment?->tracking_number ?? '—' }}</td>
                            <td class="num"><x-money :amount="$order->total" /></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-grid gap-3">
            <div class="panel">
                <div class="panel-head">
                    <h2>Paket aktif</h2>
                    <a href="{{ route('admin.shipments.index') }}" class="meta">Semua</a>
                </div>
                @if ($activeShipments->isEmpty())
                    <div class="queue-empty">Belum ada paket berjalan.</div>
                @else
                    <ul class="queue-list">
                        @foreach ($activeShipments as $shipment)
                            <li class="queue-item">
                                <div class="queue-main">
                                    <div class="queue-title mono" style="font-size: 12px">{{ $shipment->tracking_number }}</div>
                                    <div class="queue-meta">{{ $shipment->order->city }} · {{ $shipment->status->label() }}</div>
                                </div>
                                <a href="{{ route('admin.shipments.show', $shipment) }}" class="btn btn-quiet btn-sm">Buka</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h2>Webhook terakhir</h2>
                    <a href="{{ route('admin.webhooks.index') }}" class="meta">Log</a>
                </div>
                @if ($webhookEvents->isEmpty())
                    <div class="queue-empty">Belum ada callback masuk.</div>
                @else
                    <ul class="queue-list">
                        @foreach ($webhookEvents as $event)
                            <li class="queue-item">
                                <div class="queue-main">
                                    <div class="queue-title">{{ $event->status ?? '—' }}</div>
                                    <div class="queue-meta">{{ $event->tracking_number ?? '—' }} · {{ $event->received_at?->diffForHumans() }}</div>
                                </div>
                                <span class="chip {{ $event->processed_at ? 'chip-success' : ($event->error_message ? 'chip-danger' : 'chip-muted') }}">
                                    {{ $event->processed_at ? 'Diproses' : ($event->error_message ? 'Gagal' : 'Masuk') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
