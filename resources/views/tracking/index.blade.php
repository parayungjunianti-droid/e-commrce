@extends('layouts.app')

@section('title', 'Lacak paket · Sulapa')

@section('content')
    <div class="shell">
        <header class="page-head">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep">/</span>
                <span>Lacak paket</span>
            </nav>
            <h1>Lacak paket</h1>
            <p>Masukkan nomor resi yang tertera di halaman pesanan. Data diambil dari layanan pengiriman, bukan diketik ulang oleh admin.</p>
        </header>

        <form action="{{ route('tracking.index') }}" method="GET" class="track-search mb-4">
            <input type="text" name="resi" value="{{ $resi }}" class="form-control" placeholder="LGC 9928 3746 5ID" aria-label="Nomor resi" required>
            <button type="submit" class="btn btn-ink">
                <x-icon name="search" :size="16" />
                Lacak resi
            </button>
        </form>

        @if ($resi && ! $shipment)
            <div class="notice notice-danger mb-4">
                Resi <span class="mono">{{ $resi }}</span> tidak ditemukan. Periksa kembali nomor yang tercetak di label.
            </div>
        @endif

        @if ($shipment)
            @include('partials.tracking-card', ['shipment' => $shipment])
        @elseif (! $resi)
            <div class="panel" style="max-width: 720px">
                <div class="d-flex gap-3 align-items-start">
                    <span class="avatar"><x-icon name="route" :size="16" /></span>
                    <div>
                        <h3 style="font-size: 18px; margin: 0 0 4px">Di mana nomor resi saya?</h3>
                        <p style="margin: 0; font-size: 14px">Buka halaman <a href="{{ route('orders.index') }}">Pesanan</a>, lalu pilih pesanan yang sedang dikirim. Nomor resi berformat <span class="mono">LGC</span> diikuti sepuluh angka dan akhiran <span class="mono">ID</span>.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
