@extends('layouts.app')

@section('title', 'Sulapa — Kopi Toraja, dikirim sampai tujuan')

@section('content')
    @php
        $hero = $featured->first();
        $shipment = $latestShipment;
        $lastTrack = $shipment?->tracks->sortByDesc('occurred_at')->first();
        $isDelivered = $shipment?->status === \App\Enums\ShipmentStatus::Delivered;
        $destination = $shipment?->order?->city;
    @endphp

    <section class="hero">
        <div class="shell hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Kopi Toraja · disangrai di Palopo</span>
                <h1>Kopi dari lereng Toraja, <em>dikirim</em> sampai tujuan.</h1>
                <p>Biji kopi disangrai mingguan di Palopo. Setiap pesanan membuat permintaan pengiriman sendiri, jadi nomor resi dan status paket langsung terlihat di halaman pesanan.</p>
                <div class="hero-actions">
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                        Belanja kopi
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                    <a href="{{ route('tracking.index') }}" class="btn btn-outline-ink btn-lg">Lacak paket</a>
                </div>
                <dl class="hero-facts">
                    <div>
                        <dt>Asal</dt>
                        <dd>Sesean, Bittuang, Rantepao</dd>
                    </div>
                    <div>
                        <dt>Sangrai</dt>
                        <dd>Mingguan, {{ $productCount }} produk aktif</dd>
                    </div>
                    <div>
                        <dt>Kirim</dt>
                        <dd>REG &amp; EXP</dd>
                    </div>
                </dl>
            </div>

            <div class="hero-stage">
                <div class="stage-route">
                    <span class="route-stop is-current">Palopo</span>
                    <span class="route-line"></span>
                    <span class="route-stop">{{ $lastTrack ? \Illuminate\Support\Str::limit($lastTrack->location, 22) : 'Hub Makassar' }}</span>
                    <span class="route-line"></span>
                    <span class="route-stop {{ $isDelivered ? 'is-current' : '' }}">{{ $destination ?: 'Tujuan' }}</span>
                </div>

                <div class="stage-note">
                    <strong>Status paket</strong>
                    <span class="d-flex align-items-center gap-2">
                        <span class="dot-live"></span>
                        {{ $shipment?->status->label() ?? 'Menunggu resi' }}
                    </span>
                </div>

                @if ($hero)
                    <x-product-pack :product="$hero" class="stage-pack" />
                @endif

                <div class="stage-label">
                    <span class="meta">Resi pengiriman</span>
                    <div class="awb">{{ $shipment?->tracking_number ?? 'LGC ········ ID' }}</div>
                    <div class="barcode" aria-hidden="true"></div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="meta">{{ $shipment?->service_code ?? 'REG' }}</span>
                        <span class="meta">{{ $shipment?->weight_grams ? $shipment->weight_grams.' g' : '250 g' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="shell">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Katalog</span>
                    <h2>Pilihan pekan ini</h2>
                    <p>Enam produk yang paling sering dipesan, dari biji sangrai terang sampai perlengkapan seduh.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-quiet">
                    Semua produk
                    <x-icon name="arrow-right" :size="15" />
                </a>
            </div>

            <div class="product-grid">
                @foreach ($featured as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 8px">
        <div class="shell">
            <div class="steps">
                <div class="step">
                    <span class="step-num">1</span>
                    <h3>Pesanan dibuat</h3>
                    <p>Keranjang, alamat, dan layanan kurir dipilih sekali. Ongkos kirim dihitung dari berat paket, bukan taksiran.</p>
                </div>
                <div class="step">
                    <span class="step-num">2</span>
                    <h3>Resi terbit otomatis</h3>
                    <p>Admin membuat permintaan pengiriman lewat REST API. Nomor resi dan label cetak langsung tersimpan di pesanan.</p>
                </div>
                <div class="step">
                    <span class="step-num">3</span>
                    <h3>Status mengalir balik</h3>
                    <p>Setiap scan kurir dikirim sebagai webhook bertanda tangan. Pembeli melihat riwayat perjalanan terbaru tanpa membuka situs ekspedisi.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="shell origin">
            <div>
                <span class="eyebrow">Asal muasal</span>
                <h2 style="margin: 10px 0 14px">Tiga lereng, satu sangrai mingguan.</h2>
                <p>Kami mengambil biji dari tiga wilayah di Toraja: Sesean yang tinggi dan berangin, Bittuang dengan tanah vulkanik, serta Rantepao yang lebih kering. Perbedaan ketinggian dan cara petani memproses ceri membuat karakter tiap lot berbeda.</p>
                <p>Setelah sampai di Palopo, biji disortir, disangrai dalam batch kecil, lalu didiamkan semalam sebelum dikemas. Tanggal sangrai dicatat di setiap kemasan.</p>
                <dl class="origin-facts">
                    <div>
                        <dt>Ketinggian</dt>
                        <dd>1.200 – 1.700 mdpl</dd>
                    </div>
                    <div>
                        <dt>Proses</dt>
                        <dd>Washed &amp; natural</dd>
                    </div>
                    <div>
                        <dt>Titik kirim</dt>
                        <dd>Palopo, Sulawesi Selatan</dd>
                    </div>
                    <div>
                        <dt>Kurir</dt>
                        <dd>Reguler &amp; ekspres</dd>
                    </div>
                </dl>
            </div>

            <div class="origin-visual" aria-label="Peta asal kopi dan rute pengiriman">
                <svg viewBox="0 0 600 440" role="img">
                    <g fill="none" stroke="rgba(34,29,24,.14)" stroke-width="1">
                        <path d="M-20 120C60 80 130 150 210 120S360 60 440 100 560 150 640 110"/>
                        <path d="M-20 170C70 130 140 200 220 168S370 110 450 148 570 200 640 158"/>
                        <path d="M-20 224C80 184 150 252 230 220S380 164 460 200 580 250 640 212"/>
                        <path d="M-20 280C90 238 160 308 240 274S390 220 470 254 590 304 640 268"/>
                        <path d="M-20 336C100 292 170 364 250 328S400 276 480 308 600 356 640 324"/>
                        <path d="M-20 392C110 348 180 418 260 380S410 332 490 362 610 408 640 380"/>
                    </g>

                    <path d="M180 168 C 250 190, 300 268, 486 300" fill="none" stroke="#a34a22" stroke-width="1.6" stroke-dasharray="5 5"/>
                    <path d="M330 262 C 380 288, 420 296, 486 300" fill="none" stroke="#a34a22" stroke-width="1.6" stroke-dasharray="5 5"/>

                    <g font-family="Instrument Sans, sans-serif" font-size="12" fill="#564e44">
                        <circle cx="180" cy="168" r="4" fill="#221d18"/>
                        <text x="194" y="164">Sesean</text>
                        <text x="194" y="180" font-family="IBM Plex Mono, monospace" font-size="9" fill="#857a6c">1.700 m</text>

                        <circle cx="330" cy="262" r="4" fill="#221d18"/>
                        <text x="344" y="258">Bittuang</text>
                        <text x="344" y="274" font-family="IBM Plex Mono, monospace" font-size="9" fill="#857a6c">1.450 m</text>

                        <circle cx="250" cy="348" r="4" fill="#221d18"/>
                        <text x="264" y="344">Rantepao</text>
                        <text x="264" y="360" font-family="IBM Plex Mono, monospace" font-size="9" fill="#857a6c">1.200 m</text>
                    </g>

                    <g>
                        <circle cx="486" cy="300" r="9" fill="#f5f1e8" stroke="#a34a22" stroke-width="2"/>
                        <circle cx="486" cy="300" r="3.5" fill="#a34a22"/>
                        <text x="486" y="330" text-anchor="middle" font-family="Instrument Sans, sans-serif" font-size="12" font-weight="500" fill="#221d18">Palopo</text>
                        <text x="486" y="344" text-anchor="middle" font-family="IBM Plex Mono, monospace" font-size="9" fill="#857a6c">sangrai &amp; kirim</text>
                    </g>
                </svg>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 0">
        <div class="shell">
            <div class="panel d-flex flex-wrap align-items-center justify-content-between gap-3" style="padding: 26px 28px">
                <div>
                    <h3 style="margin: 0 0 4px">Sudah punya nomor resi?</h3>
                    <p style="margin: 0; font-size: 14px">Masukkan resi untuk melihat posisi paket dan riwayat scan kurir.</p>
                </div>
                <form action="{{ route('tracking.index') }}" method="GET" class="track-search" style="margin: 0">
                    <input type="text" name="resi" class="form-control" placeholder="LGC 9928 3746 5ID" aria-label="Nomor resi" required>
                    <button type="submit" class="btn btn-ink">
                        <x-icon name="search" :size="16" />
                        Lacak
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
