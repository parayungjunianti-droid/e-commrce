<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Exceptions\ApiException;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Support\Facades\DB;

class ShipmentService
{
    public function __construct(private readonly ShippingRateService $rates) {}

    public function request(Order $order, string $idempotencyKey): Shipment
    {
        $existing = Shipment::where('idempotency_key', $idempotencyKey)->first();

        if ($existing instanceof Shipment) {
            return $existing;
        }

        return DB::transaction(function () use ($order, $idempotencyKey): Shipment {
            $order->refresh();

            if ($order->status !== OrderStatus::Paid) {
                throw new ApiException(
                    409,
                    'Pengiriman hanya dapat dibuat untuk pesanan yang sudah dibayar.',
                    'ORDER_NOT_READY',
                );
            }

            $active = $order->shipments()
                ->whereIn('status', [
                    ShipmentStatus::Requested->value,
                    ShipmentStatus::PickedUp->value,
                    ShipmentStatus::InTransit->value,
                    ShipmentStatus::OutForDelivery->value,
                ])
                ->lockForUpdate()
                ->exists();

            if ($active) {
                throw new ApiException(
                    409,
                    'Pesanan ini sudah memiliki permintaan pengiriman aktif.',
                    'SHIPMENT_EXISTS',
                );
            }

            $weight = $order->load('items')->weightGrams();
            $cost = $this->rates->cost($order->courier_service, $weight);

            $shipment = Shipment::create([
                'order_id' => $order->id,
                'tracking_number' => $this->uniqueTrackingNumber(),
                'service_code' => $order->courier_service,
                'status' => ShipmentStatus::Requested,
                'shipping_cost' => $cost,
                'weight_grams' => $weight,
                'idempotency_key' => $idempotencyKey,
                'requested_at' => now(),
            ]);

            $shipment->tracks()->create([
                'status' => ShipmentStatus::Requested,
                'description' => ShipmentStatus::Requested->description(),
                'location' => config('shipping.origin.name').', '.config('shipping.origin.city'),
                'occurred_at' => now(),
            ]);

            $order->update([
                'status' => OrderStatus::Shipped,
                'shipping_cost' => $cost,
                'total' => $order->subtotal + $cost,
            ]);

            return $shipment->load('tracks');
        });
    }

    public function cancel(Shipment $shipment, string $reason): Shipment
    {
        if (! $shipment->isCancellable()) {
            throw new ApiException(
                409,
                'Pengiriman hanya dapat dibatalkan selama status masih REQUESTED.',
                'SHIPMENT_NOT_CANCELLABLE',
            );
        }

        return DB::transaction(function () use ($shipment, $reason): Shipment {
            $shipment->update([
                'status' => ShipmentStatus::Cancelled,
                'cancelled_at' => now(),
                'cancel_reason' => $reason,
            ]);

            $shipment->tracks()->create([
                'status' => ShipmentStatus::Cancelled,
                'description' => $reason,
                'location' => config('shipping.origin.name').', '.config('shipping.origin.city'),
                'occurred_at' => now(),
            ]);

            $shipment->order->update(['status' => OrderStatus::Paid]);

            return $shipment->refresh();
        });
    }

    /**
     * @param  array{location?: string|null, description?: string|null, occurred_at?: string|null}  $payload
     * @return array{shipment: Shipment, duplicate: bool}
     */
    public function applyStatus(Shipment $shipment, ShipmentStatus $status, array $payload = []): array
    {
        return DB::transaction(function () use ($shipment, $status, $payload): array {
            $shipment = Shipment::whereKey($shipment->id)->lockForUpdate()->firstOrFail();

            if ($shipment->status === $status) {
                return ['shipment' => $shipment, 'duplicate' => true];
            }

            if ($status === ShipmentStatus::Cancelled) {
                throw new ApiException(409, 'Status CANCELLED tidak dikirim melalui webhook kurir.', 'INVALID_TRANSITION');
            }

            if (! $shipment->status->canAdvanceTo($status)) {
                throw new ApiException(
                    409,
                    "Transisi {$shipment->status->value} ke {$status->value} tidak diizinkan.",
                    'INVALID_TRANSITION',
                );
            }

            $shipment->update([
                'status' => $status,
                'delivered_at' => $status === ShipmentStatus::Delivered ? now() : null,
            ]);

            $shipment->tracks()->create([
                'status' => $status,
                'description' => $payload['description'] ?? $status->description(),
                'location' => $payload['location'] ?? $this->defaultLocation($status),
                'occurred_at' => isset($payload['occurred_at']) ? now()->parse($payload['occurred_at']) : now(),
            ]);

            if ($status === ShipmentStatus::Delivered) {
                $shipment->order->update(['status' => OrderStatus::Delivered]);
            }

            return ['shipment' => $shipment->refresh(), 'duplicate' => false];
        });
    }

    public function nextStatus(Shipment $shipment): ?ShipmentStatus
    {
        $journey = ShipmentStatus::journey();
        $current = array_search($shipment->status, $journey, true);

        if ($current === false) {
            return null;
        }

        return $journey[$current + 1] ?? null;
    }

    public function defaultLocation(ShipmentStatus $status): string
    {
        return match ($status) {
            ShipmentStatus::Requested => config('shipping.origin.name').', '.config('shipping.origin.city'),
            ShipmentStatus::PickedUp => 'Agen Palopo',
            ShipmentStatus::InTransit => 'Hub Sortir Makassar',
            ShipmentStatus::OutForDelivery => 'Kurir kota tujuan',
            ShipmentStatus::Delivered => 'Alamat penerima',
            ShipmentStatus::Cancelled => 'Gudang Sulapa, Palopo',
        };
    }

    private function uniqueTrackingNumber(): string
    {
        do {
            $number = 'LGC'.random_int(1000000000, 9999999999).'ID';
        } while (Shipment::where('tracking_number', $number)->exists());

        return $number;
    }
}
