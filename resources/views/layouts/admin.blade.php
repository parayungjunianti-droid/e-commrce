<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dasbor') · Sulapa</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/fonts.css">
    <link rel="stylesheet" href="/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Navigasi dasbor">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <x-brand-mark />
            <span class="brand-word">sulapa</span>
        </a>

        <nav class="admin-nav">
            <span class="admin-nav-label">Toko</span>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                <x-icon name="dashboard" :size="17" /> Dasbor
            </a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
                <x-icon name="coffee" :size="17" /> Produk
            </a>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                <x-icon name="receipt" :size="17" /> Pesanan
            </a>

            <span class="admin-nav-label">Pengiriman</span>
            <a href="{{ route('admin.shipments.index') }}" class="{{ request()->routeIs('admin.shipments.*') ? 'is-active' : '' }}">
                <x-icon name="truck" :size="17" /> Pengiriman
            </a>
            <a href="{{ route('admin.webhooks.index') }}" class="{{ request()->routeIs('admin.webhooks.*') ? 'is-active' : '' }}">
                <x-icon name="activity" :size="17" /> Webhook masuk
            </a>

            <span class="admin-nav-label">Referensi</span>
            <a href="{{ route('docs') }}">
                <x-icon name="code" :size="17" /> Dokumentasi API
            </a>
            <a href="{{ route('home') }}">
                <x-icon name="external" :size="17" /> Lihat toko
            </a>
        </nav>

        <div class="admin-sidebar-foot">
            <div class="admin-user">
                <span class="avatar avatar-dark">{{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}</span>
                <span>
                    <span class="admin-user-name d-block">{{ auth()->user()->name }}</span>
                    <span class="admin-user-role">Admin toko</span>
                </span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-quiet btn-sm w-100 justify-content-start">
                    <x-icon name="logout" :size="16" /> Keluar
                </button>
            </form>
        </div>
    </aside>
    <div class="admin-backdrop" data-admin-backdrop></div>

    <div class="admin-main">
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-ink btn-icon admin-mobile-toggle" data-admin-toggle aria-label="Buka navigasi">
                    <x-icon name="menu" :size="18" />
                </button>
                <div>
                    <h1>@yield('title', 'Dasbor')</h1>
                    @hasSection('subtitle')
                        <p>@yield('subtitle')</p>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @yield('actions')
            </div>
        </div>

        @if (session('status'))
            <div class="notice notice-success mb-3 d-flex align-items-center gap-2">
                <x-icon name="check-circle" :size="16" />
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="notice notice-danger mb-3 d-flex align-items-center gap-2">
                <x-icon name="alert" :size="16" />
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
@stack('scripts')
</body>
</html>
