<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function __invoke(): View
    {
        return view('documentation', [
            'baseUrl' => rtrim((string) config('shipping.base_url'), '/'),
            'endpoints' => $this->endpoints(),
        ]);
    }

    /**
     * @return array<int, array{group: string, method: string, path: string, summary: string, access: string, status: string}>
     */
    private function endpoints(): array
    {
        return [
            ['group' => 'Autentikasi', 'method' => 'POST', 'path' => '/auth/token', 'summary' => 'Menerbitkan Bearer token Sanctum', 'access' => 'Publik', 'status' => '201 · 422 · 429'],
            ['group' => 'Katalog', 'method' => 'GET', 'path' => '/products', 'summary' => 'Daftar produk dengan filter, sorting, pagination', 'access' => 'Publik', 'status' => '200'],
            ['group' => 'Katalog', 'method' => 'GET', 'path' => '/products/{slug}', 'summary' => 'Detail satu produk', 'access' => 'Publik', 'status' => '200 · 404'],
            ['group' => 'Katalog', 'method' => 'GET', 'path' => '/categories', 'summary' => 'Daftar kategori dan jumlah produk', 'access' => 'Publik', 'status' => '200'],
            ['group' => 'Ongkos kirim', 'method' => 'GET', 'path' => '/shipping/rates', 'summary' => 'Simulasi tarif REG/EXP berdasarkan berat', 'access' => 'Publik', 'status' => '200 · 422'],
            ['group' => 'Pesanan', 'method' => 'GET', 'path' => '/orders', 'summary' => 'Daftar pesanan milik pemilik atau semua (admin)', 'access' => 'Bearer token', 'status' => '200 · 401'],
            ['group' => 'Pesanan', 'method' => 'POST', 'path' => '/orders', 'summary' => 'Membuat pesanan dari item keranjang', 'access' => 'Bearer token', 'status' => '201 · 422 · 401'],
            ['group' => 'Pesanan', 'method' => 'GET', 'path' => '/orders/{id}', 'summary' => 'Detail pesanan, hanya pemilik atau admin', 'access' => 'Bearer token', 'status' => '200 · 403 · 404'],
            ['group' => 'Pesanan', 'method' => 'POST', 'path' => '/orders/{id}/pay', 'summary' => 'Simulasi pembayaran pesanan pending', 'access' => 'Bearer token', 'status' => '200 · 409'],
            ['group' => 'Pesanan', 'method' => 'POST', 'path' => '/orders/{id}/cancel', 'summary' => 'Membatalkan pesanan sebelum dikirim', 'access' => 'Bearer token', 'status' => '200 · 409'],
            ['group' => 'Pengiriman', 'method' => 'POST', 'path' => '/shipments', 'summary' => 'Membuat permintaan pengiriman (idempoten)', 'access' => 'Admin · Bearer', 'status' => '201 · 200 · 409 · 422'],
            ['group' => 'Pengiriman', 'method' => 'GET', 'path' => '/shipments', 'summary' => 'Daftar pengiriman sesuai hak akses', 'access' => 'Bearer token', 'status' => '200 · 401'],
            ['group' => 'Pengiriman', 'method' => 'GET', 'path' => '/shipments/{awb}', 'summary' => 'Detail pengiriman dan riwayat status', 'access' => 'Bearer token', 'status' => '200 · 403 · 404'],
            ['group' => 'Pengiriman', 'method' => 'GET', 'path' => '/shipments/{awb}/tracks', 'summary' => 'Riwayat pergerakan paket', 'access' => 'Bearer token', 'status' => '200 · 403 · 404'],
            ['group' => 'Pengiriman', 'method' => 'PATCH', 'path' => '/shipments/{awb}/cancel', 'summary' => 'Membatalkan selama status REQUESTED', 'access' => 'Bearer token', 'status' => '200 · 409'],
            ['group' => 'Pengiriman', 'method' => 'POST', 'path' => '/shipments/{awb}/simulate-scan', 'summary' => 'Simulasi scan kurir dan kirim webhook bertanda tangan', 'access' => 'Admin · Bearer', 'status' => '200 · 409'],
            ['group' => 'Pelacakan publik', 'method' => 'GET', 'path' => '/tracking/{awb}', 'summary' => 'Status paket tanpa membuka data pribadi lengkap', 'access' => 'Publik', 'status' => '200 · 404'],
            ['group' => 'Webhook', 'method' => 'POST', 'path' => '/webhooks/shipping-status', 'summary' => 'Callback kurir dengan HMAC-SHA256', 'access' => 'Signature', 'status' => '200 · 401 · 404 · 409 · 422'],
        ];
    }
}
