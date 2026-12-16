<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\ApiException;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private readonly ShippingRateService $rates) {}

    /**
     * @param  array{recipient_name: string, recipient_phone: string, address: string, city: string, postal_code: string, courier_service: string, payment_method: string, notes?: string|null}  $data
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     */
    public function place(User $user, array $data, array $items): Order
    {
        return DB::transaction(function () use ($user, $data, $items): Order {
            $quantities = collect($items)
                ->groupBy('product_id')
                ->map(fn ($group): int => (int) $group->sum('quantity'));

            $products = Product::query()
                ->whereIn('id', $quantities->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = [];
            $subtotal = 0;
            $weight = 0;

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product instanceof Product) {
                    throw ValidationException::withMessages([
                        'items' => "Produk #{$productId} tidak ditemukan.",
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tersisa {$product->stock}.",
                    ]);
                }

                $lineTotal = $product->price * $quantity;
                $subtotal += $lineTotal;
                $weight += $product->weight_grams * $quantity;

                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'weight_grams' => $product->weight_grams,
                    'line_total' => $lineTotal,
                ];
            }

            if ($lines === []) {
                throw ValidationException::withMessages([
                    'items' => 'Keranjang tidak boleh kosong.',
                ]);
            }

            $shippingCost = $this->rates->cost($data['courier_service'], $weight);
            $isCod = $data['payment_method'] === 'cod';

            $order = Order::create([
                ...$data,
                'user_id' => $user->id,
                'code' => $this->uniqueCode(),
                'status' => $isCod ? OrderStatus::Paid : OrderStatus::Pending,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $subtotal + $shippingCost,
                'paid_at' => $isCod ? now() : null,
            ]);

            $order->items()->createMany($lines);

            foreach ($quantities as $productId => $quantity) {
                Product::whereKey($productId)->decrement('stock', $quantity);
            }

            return $order->load('items');
        });
    }

    public function markPaid(Order $order): Order
    {
        if ($order->status !== OrderStatus::Pending) {
            throw new ApiException(409, 'Pesanan tidak menunggu pembayaran.', 'INVALID_ORDER_STATE');
        }

        $order->update([
            'status' => OrderStatus::Paid,
            'paid_at' => now(),
        ]);

        return $order->refresh();
    }

    public function cancel(Order $order, string $reason = 'Dibatalkan oleh pembeli'): Order
    {
        if (! $order->status->isCancellable()) {
            throw new ApiException(409, 'Pesanan yang sudah dikirim tidak dapat dibatalkan.', 'ORDER_NOT_CANCELLABLE');
        }

        $activeShipment = $order->shipments()
            ->whereNotIn('status', ['CANCELLED'])
            ->exists();

        if ($activeShipment) {
            throw new ApiException(409, 'Pesanan sudah memiliki permintaan pengiriman aktif.', 'SHIPMENT_ACTIVE');
        }

        DB::transaction(function () use ($order, $reason): void {
            $order->update(['status' => OrderStatus::Cancelled]);

            foreach ($order->items as $item) {
                if ($item->product_id !== null) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->shipments()->where('status', 'CANCELLED')->update(['cancel_reason' => $reason]);
        });

        return $order->refresh();
    }

    private function uniqueCode(): string
    {
        do {
            $code = 'SUL-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
