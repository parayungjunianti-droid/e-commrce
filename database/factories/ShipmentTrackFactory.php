<?php

namespace Database\Factories;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Models\ShipmentTrack;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShipmentTrack>
 */
class ShipmentTrackFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shipment_id' => Shipment::factory(),
            'status' => ShipmentStatus::InTransit,
            'description' => ShipmentStatus::InTransit->description(),
            'location' => 'Hub Sortir Makassar',
            'occurred_at' => now()->subHours(2),
        ];
    }
}
