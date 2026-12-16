<?php

namespace Database\Factories;

use App\Models\WebhookEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WebhookEvent>
 */
class WebhookEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tracking_number' => 'LGC'.fake()->numerify('##########').'ID',
            'status' => 'IN_TRANSIT',
            'payload' => ['tracking_number' => 'LGC0000000000ID', 'status' => 'IN_TRANSIT'],
            'signature_valid' => true,
            'source_ip' => '127.0.0.1',
            'received_at' => now(),
        ];
    }
}
