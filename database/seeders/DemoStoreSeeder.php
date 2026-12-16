<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Services\ShippingRateService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DemoStoreSeeder extends Seeder
{
    public function run(): void
    {
        $rates = app(ShippingRateService::class);

        $admin = User::factory()->admin()->create([
            'name' => 'Hijrawati',
            'email' => 'admin@sulapa.id',
            'phone' => '081244557788',
            'address' => 'Jl. Andi Djemma No. 42',
            'city' => 'Palopo',
            'postal_code' => '91911',
        ]);

        $customers = collect([
            ['name' => 'Atiza Muchlis', 'email' => 'atiza@sulapa.id', 'city' => 'Jakarta Selatan', 'postal_code' => '12140', 'address' => 'Jl. Senopati No. 7, Kebayoran Baru'],
            ['name' => 'Milda Sibiti', 'email' => 'milda@sulapa.id', 'city' => 'Bandung', 'postal_code' => '40115', 'address' => 'Jl. Braga No. 61'],
            ['name' => 'Junianti Parayung', 'email' => 'hira@sulapa.id', 'city' => 'Makassar', 'postal_code' => '90111', 'address' => 'Jl. Sawerigading No. 18'],
        ])->mapWithKeys(fn (array $data): array => [
            $data['email'] => User::factory()->create([
                'role' => 'customer',
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => '08'.fake()->numerify('##########'),
                'address' => $data['address'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'],
            ]),
        ]);

        $categories = collect([
            'biji-kopi' => Category::create([
                'name' => 'Biji Kopi',
                'slug' => 'biji-kopi',
                'description' => 'Biji sangrai mingguan dari tiga lereng Toraja.',
            ]),
            'kantong-drip' => Category::create([
                'name' => 'Kantong Drip',
                'slug' => 'kantong-drip',
                'description' => 'Kopi bubuk dalam kantong seduh sekali pakai.',
            ]),
            'alat-seduh' => Category::create([
                'name' => 'Alat Seduh',
                'slug' => 'alat-seduh',
                'description' => 'Perlengkapan manual brew yang kami pakai sendiri.',
            ]),
        ]);

        $products = collect([
            [
                'category' => 'biji-kopi',
                'name' => 'Toraja Sesean',
                'sku' => 'SLP-BJ-001',
                'price' => 118000,
                'weight' => 500,
                'stock' => 34,
                'tone' => 'ember',
                'origin' => 'Sesean',
                'roast' => 'Light',
                'notes' => 'Jeruk manis, gula aren, teh hitam',
                'featured' => true,
                'description' => 'Lot dari ketinggian 1.700 mdpl di Sesean. Ceri dipetik selektif lalu diproses washed, menghasilkan keasaman jeruk yang bersih dengan penutup gula aren. Kami menyangrainya terang agar karakter asal tetap terbaca.',
            ],
            [
                'category' => 'biji-kopi',
                'name' => 'Toraja Bittuang',
                'sku' => 'SLP-BJ-002',
                'price' => 124000,
                'weight' => 500,
                'stock' => 26,
                'tone' => 'clay',
                'origin' => 'Bittuang',
                'roast' => 'Medium',
                'notes' => 'Cokelat hitam, rempah, almond',
                'featured' => true,
                'description' => 'Tanah vulkanik Bittuang memberi body yang lebih padat. Sangrai medium menonjolkan cokelat hitam dan rempah hangat, cocok untuk tubruk maupun espresso rumahan.',
            ],
            [
                'category' => 'biji-kopi',
                'name' => 'Rantepao Natural',
                'sku' => 'SLP-BJ-003',
                'price' => 84000,
                'weight' => 250,
                'stock' => 41,
                'tone' => 'moss',
                'origin' => 'Rantepao',
                'roast' => 'Medium-dark',
                'notes' => 'Nanas kering, karamel, cokelat susu',
                'featured' => true,
                'description' => 'Dijemur utuh di atas bedeng selama 18 hari. Proses natural membuat manis buahnya menonjol; kami menyangrai sedikit lebih gelap supaya fermentasinya tidak liar.',
            ],
            [
                'category' => 'biji-kopi',
                'name' => 'House Blend Palopo',
                'sku' => 'SLP-BJ-004',
                'price' => 198000,
                'weight' => 1000,
                'stock' => 18,
                'tone' => 'ink',
                'origin' => 'Toraja',
                'roast' => 'Medium',
                'notes' => 'Kacang panggang, karamel, jeruk',
                'featured' => false,
                'description' => 'Campuran Sesean dan Bittuang untuk konsumsi harian. Stabil di berbagai metode seduh, dari moka pot sampai mesin espresso kantor.',
            ],
            [
                'category' => 'kantong-drip',
                'name' => 'Drip Sesean · 10 kantong',
                'sku' => 'SLP-DR-001',
                'price' => 68000,
                'weight' => 120,
                'stock' => 57,
                'tone' => 'sand',
                'origin' => 'Sesean',
                'roast' => 'Medium',
                'notes' => 'Jeruk, gula aren',
                'featured' => true,
                'description' => 'Sepuluh kantong drip berisi 10 g kopi giling. Cukup tuang air panas 180 ml, tanpa alat lain. Cocok dibawa ke kantor atau perjalanan.',
            ],
            [
                'category' => 'kantong-drip',
                'name' => 'Drip Bittuang · 5 kantong',
                'sku' => 'SLP-DR-002',
                'price' => 38000,
                'weight' => 70,
                'stock' => 43,
                'tone' => 'clay',
                'origin' => 'Bittuang',
                'roast' => 'Medium',
                'notes' => 'Cokelat, almond',
                'featured' => false,
                'description' => 'Versi kecil untuk mencoba sebelum membeli satu kotak penuh. Gilingan disesuaikan dengan kertas drip, rasio 1:16.',
            ],
            [
                'category' => 'alat-seduh',
                'name' => 'V60 02 Dripper Keramik',
                'sku' => 'SLP-AS-001',
                'price' => 165000,
                'weight' => 420,
                'stock' => 12,
                'tone' => 'ink',
                'origin' => null,
                'roast' => null,
                'notes' => 'Keramik putih, 1–4 cangkir',
                'featured' => true,
                'description' => 'Dripper keramik dengan alur spiral dan lubang tunggal. Menjaga suhu lebih stabil dibanding plastik, cocok untuk resep 15 g kopi dan 250 ml air.',
            ],
            [
                'category' => 'alat-seduh',
                'name' => 'Ketel Leher Angsa 600 ml',
                'sku' => 'SLP-AS-002',
                'price' => 285000,
                'weight' => 560,
                'stock' => 9,
                'tone' => 'ink',
                'origin' => null,
                'roast' => null,
                'notes' => 'Stainless, tuang terkontrol',
                'featured' => false,
                'description' => 'Ketel stainless dengan pipa tuang tipis untuk mengatur debit air. Gagang seimbang dan tutup rapat, aman dipakai di atas kompor kecil.',
            ],
            [
                'category' => 'alat-seduh',
                'name' => 'Timbangan Kopi Digital',
                'sku' => 'SLP-AS-003',
                'price' => 150000,
                'weight' => 340,
                'stock' => 15,
                'tone' => 'moss',
                'origin' => null,
                'roast' => null,
                'notes' => 'Resolusi 0,1 g · timer',
                'featured' => true,
                'description' => 'Timbangan dengan timer bawaan untuk mengukur rasio dan waktu seduh sekaligus. Permukaan anti gores, daya tahan hingga 3 kg.',
            ],
            [
                'category' => 'alat-seduh',
                'name' => 'Server Gelas 400 ml',
                'sku' => 'SLP-AS-004',
                'price' => 120000,
                'weight' => 310,
                'stock' => 0,
                'tone' => 'clay',
                'origin' => null,
                'roast' => null,
                'notes' => 'Borosilikat, skala 400 ml',
                'featured' => false,
                'description' => 'Server kaca borosilikat dengan skala ukur dan tutup. Cukup untuk dua cangkir, aman dicuci dengan air panas.',
            ],
        ])->mapWithKeys(function (array $data) use ($categories): array {
            $category = $categories[$data['category']];

            $product = Product::create([
                'category_id' => $category->id,
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'sku' => $data['sku'],
                'description' => $data['description'],
                'origin' => $data['origin'],
                'roast' => $data['roast'],
                'notes' => $data['notes'],
                'price' => $data['price'],
                'weight_grams' => $data['weight'],
                'stock' => $data['stock'],
                'tone' => $data['tone'],
                'is_featured' => $data['featured'],
            ]);

            return [$data['sku'] => $product];
        });

        $orders = [
            ['days' => 13, 'status' => OrderStatus::Delivered, 'shipment' => ShipmentStatus::Delivered, 'user' => 'hira@sulapa.id', 'service' => 'REG', 'items' => [['SLP-BJ-002', 1], ['SLP-DR-001', 1]]],
            ['days' => 12, 'status' => OrderStatus::Delivered, 'shipment' => ShipmentStatus::Delivered, 'user' => 'atiza@sulapa.id', 'service' => 'EXP', 'items' => [['SLP-BJ-001', 2]]],
            ['days' => 10, 'status' => OrderStatus::Delivered, 'shipment' => ShipmentStatus::Delivered, 'user' => 'milda@sulapa.id', 'service' => 'REG', 'items' => [['SLP-AS-003', 1]]],
            ['days' => 9, 'status' => OrderStatus::Delivered, 'shipment' => ShipmentStatus::Delivered, 'user' => 'hira@sulapa.id', 'service' => 'REG', 'items' => [['SLP-BJ-003', 2], ['SLP-DR-002', 1]]],
            ['days' => 7, 'status' => OrderStatus::Delivered, 'shipment' => ShipmentStatus::Delivered, 'user' => 'milda@sulapa.id', 'service' => 'EXP', 'items' => [['SLP-AS-001', 1], ['SLP-BJ-001', 1]]],
            ['days' => 5, 'status' => OrderStatus::Shipped, 'shipment' => ShipmentStatus::OutForDelivery, 'user' => 'atiza@sulapa.id', 'service' => 'EXP', 'items' => [['SLP-BJ-004', 1]]],
            ['days' => 4, 'status' => OrderStatus::Shipped, 'shipment' => ShipmentStatus::InTransit, 'user' => 'hira@sulapa.id', 'service' => 'REG', 'items' => [['SLP-BJ-001', 1], ['SLP-BJ-002', 1]]],
            ['days' => 3, 'status' => OrderStatus::Shipped, 'shipment' => ShipmentStatus::InTransit, 'user' => 'milda@sulapa.id', 'service' => 'REG', 'items' => [['SLP-AS-002', 1]]],
            ['days' => 2, 'status' => OrderStatus::Shipped, 'shipment' => ShipmentStatus::PickedUp, 'user' => 'atiza@sulapa.id', 'service' => 'EXP', 'items' => [['SLP-DR-001', 2]]],
            ['days' => 1, 'status' => OrderStatus::Shipped, 'shipment' => ShipmentStatus::Requested, 'user' => 'hira@sulapa.id', 'service' => 'REG', 'items' => [['SLP-BJ-003', 1]]],
            ['days' => 1, 'status' => OrderStatus::Paid, 'shipment' => null, 'user' => 'milda@sulapa.id', 'service' => 'REG', 'items' => [['SLP-BJ-002', 2]]],
            ['days' => 0, 'status' => OrderStatus::Paid, 'shipment' => null, 'user' => 'atiza@sulapa.id', 'service' => 'EXP', 'items' => [['SLP-BJ-001', 1], ['SLP-AS-003', 1]]],
            ['days' => 0, 'status' => OrderStatus::Pending, 'shipment' => null, 'user' => 'hira@sulapa.id', 'service' => 'REG', 'items' => [['SLP-DR-002', 2]]],
            ['days' => 6, 'status' => OrderStatus::Cancelled, 'shipment' => null, 'user' => 'milda@sulapa.id', 'service' => 'REG', 'items' => [['SLP-AS-004', 1]]],
        ];

        $sequence = 1;
        $trackingSequence = 4823901;

        foreach ($orders as $spec) {
            $user = $customers[$spec['user']];
            $createdAt = Carbon::now()->subDays($spec['days'])->setTime(fake()->numberBetween(8, 19), fake()->numberBetween(0, 59));
            $items = collect($spec['items'])->map(fn (array $item) => [
                'product' => $products[$item[0]],
                'quantity' => $item[1],
            ]);

            $subtotal = $items->sum(fn (array $item): int => $item['product']->price * $item['quantity']);
            $weight = $items->sum(fn (array $item): int => $item['product']->weight_grams * $item['quantity']);
            $shipping = $rates->cost($spec['service'], $weight);

            $order = Order::create([
                'user_id' => $user->id,
                'code' => 'SUL-'.$createdAt->format('ymd').'-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT),
                'status' => $spec['status'],
                'payment_method' => $sequence % 3 === 0 ? 'cod' : 'transfer',
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => $subtotal + $shipping,
                'recipient_name' => $user->name,
                'recipient_phone' => $user->phone,
                'address' => $user->address,
                'city' => $user->city,
                'postal_code' => $user->postal_code,
                'courier_service' => $spec['service'],
                'notes' => $sequence === 7 ? 'Titip di pos keamanan bila tidak ada orang.' : null,
                'paid_at' => in_array($spec['status'], [OrderStatus::Paid, OrderStatus::Shipped, OrderStatus::Delivered], true)
                    ? $createdAt->copy()->addMinutes(24)
                    : null,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'unit_price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                    'weight_grams' => $item['product']->weight_grams,
                    'line_total' => $item['product']->price * $item['quantity'],
                ]);
            }

            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->save();

            if ($spec['shipment'] === null) {
                $sequence++;

                continue;
            }

            $requestedAt = $createdAt->copy()->addHours(fake()->numberBetween(2, 20));
            $trackingNumber = 'LGC'.str_pad((string) ($trackingSequence + $sequence * 137), 10, '0', STR_PAD_LEFT).'ID';

            $shipment = Shipment::create([
                'order_id' => $order->id,
                'tracking_number' => $trackingNumber,
                'service_code' => $spec['service'],
                'status' => $spec['shipment'],
                'shipping_cost' => $shipping,
                'weight_grams' => $weight,
                'idempotency_key' => 'seed-order-'.$order->id,
                'requested_at' => $requestedAt,
                'delivered_at' => null,
                'cancelled_at' => null,
                'cancel_reason' => null,
            ]);

            $stepIndex = array_search($spec['shipment'], ShipmentStatus::journey(), true);
            $stepCount = $stepIndex === false ? 1 : $stepIndex + 1;
            $location = config('shipping.origin.name').', '.config('shipping.origin.city');

            for ($i = 0; $i < $stepCount; $i++) {
                $status = ShipmentStatus::journey()[$i];
                $occurredAt = $requestedAt->copy()->addHours($i * fake()->numberBetween(9, 18));

                $shipment->tracks()->create([
                    'status' => $status,
                    'description' => $status->description(),
                    'location' => match ($status) {
                        ShipmentStatus::Requested => $location,
                        ShipmentStatus::PickedUp => 'Agen Palopo',
                        ShipmentStatus::InTransit => 'Hub Sortir Makassar',
                        ShipmentStatus::OutForDelivery => 'Kurir · '.$order->city,
                        ShipmentStatus::Delivered => $order->city,
                        default => $location,
                    },
                    'occurred_at' => $occurredAt,
                ]);

                if ($status === ShipmentStatus::Delivered) {
                    $shipment->delivered_at = $occurredAt;
                }
            }

            $shipment->save();

            if ($spec['shipment'] === ShipmentStatus::Delivered) {
                $order->update(['status' => OrderStatus::Delivered]);
            }

            $sequence++;

            if ($spec['shipment'] === ShipmentStatus::InTransit) {
                WebhookEvent::create([
                    'tracking_number' => $trackingNumber,
                    'status' => ShipmentStatus::InTransit->value,
                    'payload' => [
                        'tracking_number' => $trackingNumber,
                        'status' => ShipmentStatus::InTransit->value,
                        'location' => 'Hub Sortir Makassar',
                        'description' => ShipmentStatus::InTransit->description(),
                    ],
                    'signature_valid' => true,
                    'source_ip' => '127.0.0.1',
                    'received_at' => now()->subHours(6),
                    'processed_at' => now()->subHours(6),
                ]);
            }
        }

        WebhookEvent::create([
            'tracking_number' => 'LGC0000000000ID',
            'status' => 'IN_TRANSIT',
            'payload' => ['tracking_number' => 'LGC0000000000ID', 'status' => 'IN_TRANSIT'],
            'signature_valid' => false,
            'source_ip' => '10.0.0.8',
            'received_at' => now()->subMinutes(42),
            'error_message' => 'Tanda tangan webhook tidak valid.',
        ]);
    }
}
