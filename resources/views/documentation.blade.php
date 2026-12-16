@extends('layouts.app')

@section('title', 'Dokumentasi API · Sulapa')

@section('content')
    <div class="shell">
        <header class="page-head">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sep">/</span>
                <span>Dokumentasi API</span>
            </nav>
            <h1>REST API v1</h1>
            <p>Toko ini memakai API-nya sendiri: halaman checkout memanggil tarif dan pembuatan pesanan, dasbor admin membuat permintaan pengiriman, dan halaman lacak membaca status paket. Spesifikasi lengkap tersedia sebagai OpenAPI 3.1.1 di <span class="mono">docs/openapi.yaml</span>.</p>
        </header>

        <div class="cart-layout">
            <div class="d-grid gap-3">
                <section class="panel" id="mulai">
                    <div class="panel-head">
                        <h2>Mulai cepat</h2>
                        <span class="chip chip-info">Bearer token</span>
                    </div>
                    <p style="font-size: 14px">Minta token dengan email dan kata sandi akun demo. Token disimpan sebagai Bearer dan dikirim pada header <span class="mono">Authorization</span>.</p>

                    <div class="code-block mb-3"><span class="c"># 1. terbitkan token</span>
curl -X POST {{ $baseUrl }}/auth/token \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@sulapa.id","password":"password","device_name":"postman"}'

<span class="c"># 2. gunakan token</span>
curl {{ $baseUrl }}/orders \
  -H "Accept: application/json" \
  -H "Authorization: Bearer &lt;token&gt;"</div>

                    <dl class="detail-list">
                        <div class="detail-row">
                            <dt>Base URL</dt>
                            <dd class="mono">{{ $baseUrl }}</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Format</dt>
                            <dd>JSON · <span class="mono">application/json</span></dd>
                        </div>
                        <div class="detail-row">
                            <dt>Autentikasi</dt>
                            <dd>Sanctum personal access token</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Rate limit</dt>
                            <dd>60 permintaan/menit · 6/menit untuk token</dd>
                        </div>
                    </dl>
                </section>

                <section class="panel" id="endpoint">
                    <div class="panel-head">
                        <h2>Daftar endpoint</h2>
                        <span class="meta">{{ count($endpoints) }} operasi</span>
                    </div>

                    <div class="table-responsive">
                        <table class="docs-table">
                            <thead>
                            <tr>
                                <th>Metode</th>
                                <th>Path</th>
                                <th>Ringkasan</th>
                                <th>Akses</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($endpoints as $endpoint)
                                <tr>
                                    <td><span class="method method-{{ strtolower($endpoint['method']) }}">{{ $endpoint['method'] }}</span></td>
                                    <td class="mono" style="white-space: nowrap; font-size: 12px; max-width: 200px; overflow: hidden; text-overflow: ellipsis">{{ $endpoint['path'] }}</td>
                                    <td style="max-width: 320px">
                                        {{ $endpoint['summary'] }}
                                        <div class="meta">{{ $endpoint['group'] }}</div>
                                    </td>
                                    <td style="font-size: 12.5px">{{ $endpoint['access'] }}</td>
                                    <td class="meta" style="white-space: nowrap">{{ $endpoint['status'] }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="panel" id="alur">
                    <div class="panel-head">
                        <h2>Alur pesanan ke pengiriman</h2>
                    </div>

                    <div class="code-block mb-3"><span class="c"># buat pesanan (butuh token pembeli)</span>
POST {{ $baseUrl }}/orders
{
  "recipient_name": "Hijrawati",
  "recipient_phone": "081234567890",
  "address": "Jl. Sawerigading 18",
  "city": "Makassar",
  "postal_code": "90111",
  "courier_service": "REG",
  "payment_method": "transfer",
  "items": [{"product_id": 1, "quantity": 2}]
}

<span class="c"># bayar, lalu buat permintaan pengiriman (butuh token admin)</span>
POST {{ $baseUrl }}/orders/1/pay
POST {{ $baseUrl }}/shipments
Idempotency-Key: order-1-percobaan-1
{"order_id": 1}</div>

                    <p style="font-size: 14px">Pengiriman mengembalikan nomor resi berformat <span class="mono">LGC</span> + 10 digit + <span class="mono">ID</span>. Kunci idempotensi mencegah dua permintaan menghasilkan dua resi. Permintaan dengan kunci yang sama mengembalikan <span class="mono">200</span> dan data resi yang sudah ada; pesanan yang sudah punya resi mengembalikan <span class="mono">409</span>.</p>
                </section>

                <section class="panel" id="webhook">
                    <div class="panel-head">
                        <h2>Webhook status pengiriman</h2>
                        <span class="chip chip-info">HMAC-SHA256</span>
                    </div>

                    <p style="font-size: 14px">Kurir mengirim body JSON apa adanya. Server menghitung <span class="mono">hash_hmac('sha256', $body, $secret)</span> dan membandingkannya dengan header <span class="mono">X-Signature</span> memakai <span class="mono">hash_equals</span>. Payload yang salah tanda tangan tetap dicatat di tabel <span class="mono">webhook_events</span>, tetapi tidak mengubah status paket.</p>

                    <div class="code-block mb-3"><span class="c"># contoh kiriman kurir</span>
POST {{ $baseUrl }}/webhooks/shipping-status
X-Signature: sha256=&lt;hmac&gt;
{
  "tracking_number": "LGC1234567890ID",
  "status": "IN_TRANSIT",
  "location": "Hub Sortir Makassar",
  "description": "Paket tiba di hub sortir tujuan.",
  "occurred_at": "2026-12-16T09:30:00+08:00"
}</div>

                    <dl class="detail-list">
                        <div class="detail-row">
                            <dt>Status valid</dt>
                            <dd class="mono">REQUESTED → PICKED_UP → IN_TRANSIT → OUT_FOR_DELIVERY → DELIVERED</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Boleh dibatalkan</dt>
                            <dd>Hanya selama status <span class="mono">REQUESTED</span></dd>
                        </div>
                        <div class="detail-row">
                            <dt>Duplikat</dt>
                            <dd>Status yang sama tidak membuat baris riwayat baru</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Signature gagal</dt>
                            <dd class="mono">401 INVALID_SIGNATURE</dd>
                        </div>
                    </dl>
                </section>
            </div>

            <aside class="d-grid gap-3">
                <div class="panel">
                    <div class="panel-head"><h2>Artefak</h2></div>
                    <ul class="d-grid gap-2" style="list-style: none; padding: 0; margin: 0; font-size: 13.5px">
                        <li><a href="/docs/openapi.yaml">OpenAPI 3.1.1</a><div class="meta">docs/openapi.yaml</div></li>
                        <li><a href="/docs/postman_collection.json">Koleksi Postman</a><div class="meta">docs/postman_collection.json</div></li>
                        <li><a href="{{ route('tracking.index') }}">Halaman lacak publik</a><div class="meta">GET /api/v1/tracking/{{ '{awb}' }}</div></li>
                    </ul>
                </div>

                <div class="panel">
                    <div class="panel-head"><h2>Tim pengembang</h2></div>
                    <dl class="detail-list">
                        <div class="detail-row">
                            <dt>Kelompok 2</dt>
                            <dd class="mono" style="font-size: 12px">Web Service UTS</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Hijrawati</dt>
                            <dd class="mono" style="font-size: 12px">IK2311029</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Atiza Muchlis</dt>
                            <dd class="mono" style="font-size: 12px">IK2311002</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Milda Sibiti</dt>
                            <dd class="mono" style="font-size: 12px">IK2311066</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Junianti Parayung</dt>
                            <dd class="mono" style="font-size: 12px">IK2311048</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Mata kuliah</dt>
                            <dd>Web Service · Universitas Mega Buana Palopo</dd>
                        </div>
                    </dl>
                </div>

                <div class="panel">
                    <div class="panel-head"><h2>Akun demo</h2></div>
                    <dl class="detail-list">
                        <div class="detail-row">
                            <dt>Admin</dt>
                            <dd class="mono" style="font-size: 12px">admin@sulapa.id</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Pembeli</dt>
                            <dd class="mono" style="font-size: 12px">hira@sulapa.id</dd>
                        </div>
                        <div class="detail-row">
                            <dt>Kata sandi</dt>
                            <dd class="mono">password</dd>
                        </div>
                    </dl>
                </div>

                <div class="panel">
                    <div class="panel-head"><h2>Kode status</h2></div>
                    <dl class="detail-list">
                        <div class="detail-row"><dt>200 / 201</dt><dd>Berhasil</dd></div>
                        <div class="detail-row"><dt>401</dt><dd>Token atau signature tidak sah</dd></div>
                        <div class="detail-row"><dt>403</dt><dd>Bukan pemilik data</dd></div>
                        <div class="detail-row"><dt>404</dt><dd>Data tidak ditemukan</dd></div>
                        <div class="detail-row"><dt>409</dt><dd>Transisi status bentrok</dd></div>
                        <div class="detail-row"><dt>422</dt><dd>Validasi gagal</dd></div>
                        <div class="detail-row"><dt>429</dt><dd>Rate limit</dd></div>
                    </dl>
                </div>

                <div class="notice">
                    <span class="mono">web-console</span><br>
                    Aplikasi web memakai cookie sesi yang sama untuk memanggil API, jadi tidak perlu menempel token di JavaScript.
                </div>
            </aside>
        </div>
    </div>
@endsection
