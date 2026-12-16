@extends('layouts.app')

@section('title', 'Resi '.$shipment->tracking_number.' · Sulapa')

@section('content')
    <div class="shell">
        <header class="page-head">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep">/</span>
                <a href="{{ route('tracking.index') }}">Lacak paket</a>
                <span class="sep">/</span>
                <span>{{ $shipment->tracking_number }}</span>
            </nav>
            <h1 style="font-size: clamp(1.8rem, 3vw, 2.4rem)">Perjalanan paket</h1>
            <p>Riwayat scan kurir untuk pesanan {{ $shipment->order->code }}.</p>
        </header>

        @include('partials.tracking-card', ['shipment' => $shipment])

        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
            <a href="{{ route('tracking.index') }}" class="btn btn-quiet">
                <x-icon name="chevron-left" :size="15" />
                Lacak resi lain
            </a>
            @auth
                @if (auth()->id() === $shipment->order->user_id || auth()->user()->isAdmin())
                    <a href="{{ route('orders.show', $shipment->order) }}" class="btn btn-outline-ink">Lihat pesanan</a>
                @endif
            @endauth
        </div>
    </div>
@endsection
