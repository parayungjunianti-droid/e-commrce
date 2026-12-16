# Sulapa — E-Commerce & Shipping Integration

Sulapa adalah toko kopi Toraja di Palopo yang membangun sistem e-commerce dengan integrasi
layanan pengiriman (Logistic Cepat). Aplikasi ini dibangun dengan Laravel 13, MySQL, Bootstrap 5,
dan PHP 8.5 — tanpa React, tanpa npm, tanpa Vite. Semua visual digambar dengan SVG.

## Anggota Kelompok 2

| Nama | NIM |
|------|-----|
| Hijrawati | IK2311029 |
| Atiza Muchlis | IK2311002 |
| Milda Sibiti | IK2311066 |
| Junianti Parayung | IK2311048 |

Mata kuliah: Web Service · Program Studi Informatika · Universitas Mega Buana Palopo

## Fitur Utama

### Toko (storefront)
- Katalog produk kopi dan perlengkapan seduh dengan halaman detail
- Keranjang belanja dengan simpanan sesi
- Checkout: alamat penerima, tarif kurir otomatis, pembuatan pesanan melalui API
- Halaman pesanan pelanggan dengan status dan resi pelacakan
- Halaman pelacakan publik berdasarkan nomor resi

### Dasbor Admin
- Statistik pendapatan, pesanan, paket di jalan
- Manajemen produk (CRUD)
- Manajemen pesanan (bayar, batalkan, buat pengiriman)
- Manajemen pengiriman (simulasi scan, cetak label, batalkan)
- Log webhook masuk

### REST API (v1)
- Autentikasi dengan Sanctum Bearer token
- Katalog produk, kategori, tarif pengiriman
- Pesanan: buat, bayar, batalkan
- Pengiriman: buat (idempoten), track, batalkan, simulasi scan
- Webhook status pengiriman dengan HMAC-SHA256
- Pelacakan publik tanpa autentikasi

## Arsitektur

```
app/
  Enums/              OrderStatus, ShipmentStatus
  Exceptions/         ApiException
  Http/
    Controllers/      API (v1), Web, Admin, Auth
    Middleware/       EnsureUserIsAdmin
    Resources/        JSON API resources
    Requests/         Form requests
  Models/             User, Category, Product, Order, OrderItem, Shipment, ShipmentTrack, WebhookEvent
  Policies/           OrderPolicy, ShipmentPolicy
  Services/           CartService, OrderService, ShipmentService, ShippingRateService, WebhookService
config/
  shipping.php        Tarif dan pengaturan kurir
database/
  migrations/         Tabel aplikasi
  seeders/            DemoStoreSeeder (14 hari data demo)
routes/
  api.php             REST API v1
  web.php             Web, admin, auth
```

## Persyaratan

- PHP 8.5+
- MySQL 8+
- Composer
- `ext-pdo`, `ext-mbstring`, `ext-openssl`

---

## Cara Menjalankan Aplikasi

### 1. Clone dan instal dependensi

```bash
cd /mnt/09427C8A6F261AE2/Joki/project-web-service-juni/e-commrce
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Jalankan MySQL (port 3307)

Proyek ini menggunakan MySQL pada port **3307** untuk menghindari bentrok dengan MySQL sistem.

Jika MySQL belum berjalan, jalankan instance pribadi:

```bash
mysqld --basedir=/usr \
  --datadir=$HOME/.local/share/mysql-ecommrce/data \
  --socket=$HOME/.local/share/mysql-ecommrce/mysql.sock \
  --port=3307 \
  --bind-address=127.0.0.1 \
  --pid-file=$HOME/.local/share/mysql-ecommrce/mysql.pid \
  --log-error=$HOME/.local/share/mysql-ecommrce/error.log \
  --mysqlx=OFF &
```

Pastikan `.env` sudah sesuai:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=ecommrce
DB_USERNAME=ecommrce
DB_PASSWORD=ecommrce
```

### 3. Migrasi dan seeding database

```bash
php artisan migrate:fresh --seed
```

Seeder akan membuat:
- 3 kategori, 10 produk (termasuk 1 stok habis)
- 4 user demo (1 admin + 3 pelanggan)
- 14 pesanan dengan status bervariasi, pengiriman, dan webhook events

### 4. Jalankan server

```bash
php artisan serve
```

Buka browser ke: **http://127.0.0.1:8000**

---

## Akun Demo

| Email | Peran | Nama | NIM | Password |
|-------|-------|------|-----|----------|
| admin@sulapa.id | Admin toko | Hijrawati | IK2311029 | password |
| atiza@sulapa.id | Pelanggan | Atiza Muchlis | IK2311002 | password |
| milda@sulapa.id | Pelanggan | Milda Sibiti | IK2311066 | password |
| hira@sulapa.id | Pelanggan | Junianti Parayung | IK2311048 | password |

---

## Alur Demo (Web)

1. Masuk sebagai `hira@sulapa.id` (Junianti Parayung)
2. Beranda → pilih produk → tambahkan ke keranjang
3. Keranjang → checkout → isi alamat, pilih layanan kurir (REG/EXP), buat pesanan
4. Halaman pesanan → konfirmasi pembayaran (mode demo)
5. Masuk sebagai `admin@sulapa.id` (Hijrawati) → Dasbor → "Menunggu resi" → buat resi
6. Simulasi scan kurir → status paket berubah di halaman pelacakan
7. Admin cetak label pengiriman

---

## Testing dengan Postman

Koleksi Postman sudah tersedia di `docs/postman_collection.json`. Anda bisa mengimpor file tersebut langsung ke Postman, atau menambahkan endpoint secara manual seperti tutorial di bawah.

### Persiapan Postman

1. Buka Postman, pilih **Import**, lalu pilih file `docs/postman_collection.json`.
2. Atur variabel koleksi (tab **Variables** di koleksi):
   - `baseUrl`: `http://127.0.0.1:8000/api/v1`
   - `token`: (kosong, akan diisi otomatis setelah login)
   - `orderId`: (kosong)
   - `awb`: (kosong)
   - `signature`: (kosong)

---

### Langkah 1: Terbitkan Bearer Token

| Item | Nilai |
|------|-------|
| Method | `POST` |
| URL | `{{baseUrl}}/auth/token` |
| Header | `Content-Type: application/json` |
| Body (raw JSON) | `{"email":"admin@sulapa.id","password":"password","device_name":"postman"}` |

**Hasil yang diharapkan:** status `201`, body berisi `data.token`.

Tambahkan skrip **Tests** untuk menyimpan token otomatis:

```javascript
if (responseCode === 201) {
    pm.collectionVariables.set('token', pm.response.json().data.token);
}
```

---

### Langkah 2: Lihat Daftar Produk

| Item | Nilai |
|------|-------|
| Method | `GET` |
| URL | `{{baseUrl}}/products?per_page=50` |
| Auth | Tidak perlu |

**Hasil yang diharapkan:** status `200`, daftar produk dalam `data`.

---

### Langkah 3: Lihat Tarif Pengiriman

| Item | Nilai |
|------|-------|
| Method | `GET` |
| URL | `{{baseUrl}}/shipping/rates?weight_grams=500` |
| Auth | Tidak perlu |

**Hasil yang diharapkan:** status `200`, tarif REG dan EXP dalam `data`.

---

### Langkah 4: Buat Pesanan (membutuhka token pelanggan)

Login terlebih dahulu sebagai `hira@sulapa.id` untuk mendapatkan token, lalu:

| Item | Nilai |
|------|-------|
| Method | `POST` |
| URL | `{{baseUrl}}/orders` |
| Header | `Authorization: Bearer {{token}}`, `Content-Type: application/json` |
| Body (raw JSON) | `{"recipient_name":"Junianti Parayung","recipient_phone":"081234567890","address":"Jl. Sawerigading 18","city":"Makassar","postal_code":"90111","courier_service":"REG","payment_method":"transfer","items":[{"product_id":1,"quantity":2}]}` |

**Hasil yang diharapkan:** status `201`, pesanan dibuat dengan `data.id` dan `data.code`.

Simpan `orderId` di skrip **Tests**:

```javascript
if (responseCode === 201) {
    pm.collectionVariables.set('orderId', pm.response.json().data.id);
}
```

---

### Langkah 5: Bayar Pesanan (membutuhka token pelanggan)

| Item | Nilai |
|------|-------|
| Method | `POST` |
| URL | `{{baseUrl}}/orders/{{orderId}}/pay` |
| Header | `Authorization: Bearer {{token}}` |

**Hasil yang diharapkan:** status `200`, status pesanan berubah menjadi `paid`.

---

### Langkah 6: Buat Permintaan Pengiriman (membutuhka token admin)

Login sebagai `admin@sulapa.id` untuk mendapatkan token admin, lalu:

| Item | Nilai |
|------|-------|
| Method | `POST` |
| URL | `{{baseUrl}}/shipments` |
| Header | `Authorization: Bearer {{token}}`, `Content-Type: application/json`, `Idempotency-Key: order-{{orderId}}-{{$guid}}` |
| Body (raw JSON) | `{"order_id": {{orderId}}}` |

**Hasil yang diharapkan:** status `201`, nomor resi `data.tracking_number` (format `LGC` + 10 digit + `ID`).

Simpan `awb`:

```javascript
if (responseCode === 201 || responseCode === 200) {
    pm.collectionVariables.set('awb', pm.response.json().data.tracking_number);
}
```

Coba kirim request yang sama lagi (Idempotency-Key sama) → harusnya kembali `200` dengan data resi yang sama (idempoten).

---

### Langkah 7: Lihat Detail Pengiriman

| Item | Nilai |
|------|-------|
| Method | `GET` |
| URL | `{{baseUrl}}/shipments/{{awb}}` |
| Header | `Authorization: Bearer {{token}}` (admin atau pemilik pesanan) |

**Hasil yang diharapkan:** status `200`, detail pengiriman dan riwayat track.

---

### Langkah 8: Simulasi Scan Kurir (admin)

| Item | Nilai |
|------|-------|
| Method | `POST` |
| URL | `{{baseUrl}}/shipments/{{awb}}/simulate-scan` |
| Header | `Authorization: Bearer {{token}}` (admin) |

**Hasil yang diharapkan:** status `200`, status pengiriman maju satu tahap (misal `PICKED_UP` → `IN_TRANSIT`).

---

### Langkah 9: Pelacakan Publik (tanpa autentikasi)

| Item | Nilai |
|------|-------|
| Method | `GET` |
| URL | `{{baseUrl}}/tracking/{{awb}}` |
| Auth | Tidak perlu |

**Hasil yang diharapkan:** status `200`, status paket tanpa data pribadi lengkap.

---

### Langkah 10: Kirim Webhook Status (simulasi kurir)

Buat signature HMAC-SHA256 terlebih dahulu. Contoh dengan Python:

```python
import hmac, hashlib, json
payload = json.dumps({
    "tracking_number": "{{awb}}",
    "status": "DELIVERED",
    "location": "Makassar",
    "description": "Paket diterima oleh penerima.",
    "occurred_at": "2026-12-17T10:00:00+08:00"
})
signature = hmac.new(b'sulapa-local-shared-secret', payload.encode(), hashlib.sha256).hexdigest()
print('sha256=' + signature)
```

Salin hasil signature, lalu di Postman:

| Item | Nilai |
|------|-------|
| Method | `POST` |
| URL | `{{baseUrl}}/webhooks/shipping-status` |
| Header | `Content-Type: application/json`, `X-Signature: sha256=<hasil-hmac>` |
| Body (raw JSON) | `{"tracking_number":"{{awb}}","status":"DELIVERED","location":"Makassar","description":"Paket diterima oleh penerima.","occurred_at":"2026-12-17T10:00:00+08:00"}` |

**Hasil yang diharapkan:** status `200`, paket berstatus `DELIVERED`.

Coba kirim dengan signature salah → harusnya `401 INVALID_SIGNATURE`.

---

### Langkah 11: Batalkan Pengiriman (admin, hanya REQUESTED)

| Item | Nilai |
|------|-------|
| Method | `PATCH` |
| URL | `{{baseUrl}}/shipments/{{awb}}/cancel` |
| Header | `Authorization: Bearer {{token}}` (admin), `Content-Type: application/json` |
| Body (raw JSON) | `{"reason":"Dibatalkan dari Postman"}` |

**Hasil yang diharapkan:** status `200`, pengiriman berstatus `CANCELLED`.

---

## Daftar Endpoint API Lengkap

Lihat halaman dokumentasi di aplikasi: **http://127.0.0.1:8000/dokumentasi**

Atau buka spesifikasi langsung:
- OpenAPI 3.1.1: `docs/openapi.yaml`
- Koleksi Postman: `docs/postman_collection.json`

---

## Testing Otomatis (Pest)

```bash
vendor/bin/pest
```

32 test mencakup autentikasi, katalog, pesanan, pengiriman, dan webhook.

---

## Code Style

```bash
vendor/bin/pint app/ routes/ tests/
```

---

## Endpoint Webhook

Kurir mengirim callback ke:

```
POST /api/v1/webhooks/shipping-status
X-Signature: sha256=<hmac-sha256>
```

Body JSON apa adanya. Server memverifikasi tanda tangan dengan kunci rahasia dari
`config('shipping.webhook_secret')` dan hanya memperbarui status jika tanda tangan valid.

---

## MySQL Port 3307

Proyek ini menggunakan port 3307 untuk menghindari bentrok dengan MySQL sistem.
Pastikan `DB_PORT=3307` di `.env` sesuai dengan instance MySQL yang berjalan.

---

## Lisensi

Proyek kuliah — Web Service, UAS & UTS.