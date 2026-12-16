<?php

namespace App\Http\Resources;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Shipment
 */
class ShipmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tracking_number' => $this->tracking_number,
            'service_code' => $this->service_code,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'shipping_cost' => $this->shipping_cost,
            'weight_grams' => $this->weight_grams,
            'order' => $this->whenLoaded('order', fn (): array => [
                'id' => $this->order->id,
                'code' => $this->order->code,
                'recipient_name' => $this->order->recipient_name,
                'city' => $this->order->city,
            ]),
            'requested_at' => $this->requested_at?->toIso8601String(),
            'delivered_at' => $this->delivered_at?->toIso8601String(),
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'cancel_reason' => $this->cancel_reason,
            'tracks' => ShipmentTrackResource::collection($this->whenLoaded('tracks')),
        ];
    }
}
