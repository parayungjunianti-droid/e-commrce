@extends('layouts.admin')

@section('title', 'Webhook masuk')
@section('subtitle', 'Callback dari layanan pengiriman, termasuk yang ditolak')

@section('content')
    <div class="notice mb-3" style="font-size: 13px">
        Setiap callback dicatat sebelum tanda tangan diperiksa. Baris dengan status gagal tetap disimpan supaya masalah integrasi bisa ditelusuri.
        Endpoint: <span class="mono">POST /api/v1/webhooks/shipping-status</span>
    </div>

    <div class="table-panel">
        <div class="table-panel-head">
            <h2>{{ $events->total() }} event</h2>
            <span class="meta">Halaman {{ $events->currentPage() }} / {{ $events->lastPage() }}</span>
        </div>

        @if ($events->isEmpty())
            <div class="p-4 text-center text-muted-soft">Belum ada webhook masuk.</div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Resi</th>
                        <th>Status dikirim</th>
                        <th>Tanda tangan</th>
                        <th>Hasil</th>
                        <th>IP</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td class="meta">{{ $event->received_at?->translatedFormat('j M Y, H:i:s') }}</td>
                            <td class="awb">{{ $event->tracking_number ?? '—' }}</td>
                            <td>
                                @php($status = \App\Enums\ShipmentStatus::tryFrom((string) $event->status))
                                {{ $status?->label() ?? ($event->status ?? '—') }}
                            </td>
                            <td>
                                <span class="chip {{ $event->signature_valid ? 'chip-success' : 'chip-danger' }}">
                                    {{ $event->signature_valid ? 'Valid' : 'Tidak valid' }}
                                </span>
                            </td>
                            <td>
                                @if ($event->processed_at)
                                    <span class="chip chip-success">Diproses</span>
                                    <div class="meta">{{ $event->processed_at->translatedFormat('H:i:s') }}</div>
                                @elseif ($event->error_message)
                                    <span class="chip chip-danger">Ditolak</span>
                                    <div class="meta">{{ $event->error_message }}</div>
                                @else
                                    <span class="chip chip-muted">Tercatat</span>
                                @endif
                            </td>
                            <td class="meta">{{ $event->source_ip ?? '—' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">{{ $events->links() }}</div>
@endsection
