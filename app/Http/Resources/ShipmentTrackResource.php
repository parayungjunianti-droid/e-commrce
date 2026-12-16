<?php

namespace App\Http\Resources;

use App\Models\ShipmentTrack;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ShipmentTrack
 */
class ShipmentTrackResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'description' => $this->description,
            'location' => $this->location,
            'occurred_at' => $this->occurred_at?->toIso8601String(),
        ];
    }
}
