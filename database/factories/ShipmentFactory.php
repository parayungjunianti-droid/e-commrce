<?php

namespace Database\Factories;

use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory()->shipped(),
            'tracking_number' => 'LGC'.fake()->numerify('##########').'ID',
            'service_code' => fake()->randomElement(['REG', 'EXP']),
            'status' => ShipmentStatus::Requested,
            'shipping_cost' => fake()->randomElement([18000, 24000, 32000]),
            'weight_grams' => fake()->numberBetween(200, 2000),
            'idempotency_key' => (string) Str::uuid(),
            'requested_at' => now()->subHours(3),
            'delivered_at' => null,
            'cancelled_at' => null,
            'cancel_reason' => null,
        ];
    }
}
