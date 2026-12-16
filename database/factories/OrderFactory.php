<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(80, 420) * 1000;
        $shipping = fake()->randomElement([18000, 24000, 32000]);

        return [
            'user_id' => User::factory(),
            'code' => 'SUL-'.Str::upper(Str::random(8)),
            'status' => OrderStatus::Pending,
            'payment_method' => fake()->randomElement(['transfer', 'cod']),
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'total' => $subtotal + $shipping,
            'recipient_name' => fake()->name(),
            'recipient_phone' => '08'.fake()->numerify('##########'),
            'address' => fake()->streetAddress(),
            'city' => fake()->randomElement(['Palopo', 'Makassar', 'Jakarta Selatan', 'Bandung']),
            'postal_code' => fake()->numerify('#####'),
            'courier_service' => fake()->randomElement(['REG', 'EXP']),
            'notes' => null,
            'paid_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (): array => [
            'status' => OrderStatus::Paid,
            'paid_at' => now()->subHours(6),
        ]);
    }

    public function shipped(): static
    {
        return $this->state(fn (): array => [
            'status' => OrderStatus::Shipped,
            'paid_at' => now()->subDays(2),
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn (): array => [
            'status' => OrderStatus::Delivered,
            'paid_at' => now()->subDays(4),
        ]);
    }
}
