<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sulapa — Kopi Toraja, dikirim sampai tujuan')</title>
    <meta name="description" content="@yield('description', 'Sulapa memanggang kopi Toraja di Palopo. Pesan biji kopi dan perlengkapan seduh, resi dibuat otomatis, status paket bisa dilacak.')">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/fonts.css">
    <link rel="stylesheet" href="/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<div class="announce">
    <div class="shell announce-inner">
        <span><span class="dot-live"></span>Sangrai mingguan di Palopo, Sulawesi Selatan</span>
        <span class="d-none d-md-inline">REG 2–4 hari · EXP 1–2 hari · resi otomatis</span>
    </div>
</div>

<header class="site-header">
    <div class="shell header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Sulapa, beranda">
            <x-brand-mark />
            <span class="brand-word">sulapa</span>
        </a>

        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'is-active' : '' }}">Produk</a>
            <a href="{{ route('tracking.index') }}" class="{{ request()->routeIs('tracking.*') ? 'is-active' : '' }}">Lacak paket</a>
            <a href="{{ route('docs') }}" class="{{ request()->routeIs('docs') ? 'is-active' : '' }}">Dokumentasi API</a>
        </nav>

        <div class="header-actions">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-ink btn-sm">Dasbor toko</a>
                @else
                    <a href="{{ route('orders.index') }}" class="btn btn-quiet btn-sm {{ request()->routeIs('orders.*') ? 'is-active' : '' }}">Pesanan</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-quiet btn-sm">Masuk</a>
            @endauth

            <a href="{{ route('cart.index') }}" class="btn btn-outline-ink btn-sm" aria-label="Keranjang">
                <x-icon name="bag" :size="16" />
                <span class="d-none d-sm-inline">Keranjang</span>
                @if (app(\App\Services\CartService::class)->count() > 0)
                    <span class="cart-count">{{ app(\App\Services\CartService::class)->count() }}</span>
                @endif
            </a>
        </div>
    </div>
</header>

<main>
    @if (session('status'))
        <div class="shell" style="padding-top: 20px">
            <div class="notice notice-success d-flex align-items-center gap-2">
                <x-icon name="check-circle" :size="16" />
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="shell" style="padding-top: 20px">
            <div class="notice notice-danger d-flex align-items-center gap-2">
                <x-icon name="alert" :size="16" />
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="shell">
        <div class="footer-grid">
            <div>
                <h4>sulapa</h4>
                <p style="max-width: 32ch">Kopi dari dataran tinggi Toraja, disangrai di Palopo. Setiap pesanan terhubung ke permintaan pengiriman dan riwayat perjalanan paket.</p>
            </div>
            <div class="footer-col">
                <h5>Belanja</h5>
                <ul>
                    <li><a href="{{ route('products.index') }}">Semua produk</a></li>
                    @foreach (\App\Models\Category::orderBy('name')->get() as $category)
                        <li><a href="{{ route('products.index', ['kategori' => $category->slug]) }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="footer-col">
                <h5>Bantuan</h5>
                <ul>
                    <li><a href="{{ route('tracking.index') }}">Lacak paket</a></li>
                    <li><a href="{{ route('cart.index') }}">Keranjang</a></li>
                    @auth
                        <li><a href="{{ route('orders.index') }}">Pesanan saya</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register') }}">Buat akun</a></li>
                    @endauth
                </ul>
            </div>
            <div class="footer-col">
                <h5>Integrasi</h5>
                <ul>
                    <li><a href="{{ route('docs') }}">REST API v1</a></li>
                    <li><a href="{{ route('docs') }}#openapi">Spesifikasi OpenAPI</a></li>
                    <li><a href="{{ route('docs') }}#webhook">Webhook pengiriman</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 Sulapa, Palopo</span>
            <span>Proyek Web Service · data demo</span>
        </div>
    </div>
</footer>

<script src="/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
@stack('scripts')
</body>
</html>
