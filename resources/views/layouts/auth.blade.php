<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') · Sulapa</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/css/fonts.css">
    <link rel="stylesheet" href="/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<main class="auth-wrap">
    <section class="auth-side">
        <x-product-pack :product="(object) ['id' => 94, 'slug' => 'toraja-sesean', 'tone' => 'ember', 'origin' => 'Sesean', 'weight_grams' => 250, 'name' => 'Toraja Sesean']" />
        <div class="auth-side-copy">
            <a class="brand mb-4" href="{{ route('home') }}">
                <x-brand-mark />
                <span class="brand-word">sulapa</span>
            </a>
            <h2>Satu akun, dari pesanan sampai resi.</h2>
            <p>Simpan alamat pengiriman, selesaikan pesanan lebih cepat, dan pantau status paket tanpa keluar dari halaman pesanan.</p>
        </div>
    </section>

    <section class="auth-main">
        <div class="auth-card">
            <span class="eyebrow">Sulapa</span>
            @yield('content')
        </div>
    </section>
</main>

<script src="/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
</body>
</html>
