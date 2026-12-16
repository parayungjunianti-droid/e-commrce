<?php

namespace App\Services;

use InvalidArgumentException;

class ShippingRateService
{
    /**
     * @return array<string, array{code: string, label: string, eta: string, cost: int, currency: string}>
     */
    public function quote(int $weightGrams): array
    {
        $weightGrams = max(1, $weightGrams);
        $billableKg = max(1, (int) ceil($weightGrams / 1000));

        $quotes = [];

        foreach (config('shipping.services') as $code => $service) {
            $extraKg = max(0, $billableKg - 1);
            $quotes[$code] = [
                'code' => $code,
                'label' => $service['label'],
                'eta' => $service['eta'],
                'cost' => (int) ($service['base'] + $extraKg * $service['per_kg']),
                'currency' => 'IDR',
            ];
        }

        return $quotes;
    }

    public function cost(string $serviceCode, int $weightGrams): int
    {
        $quotes = $this->quote($weightGrams);
        $code = strtoupper($serviceCode);

        if (! isset($quotes[$code])) {
            throw new InvalidArgumentException("Layanan {$serviceCode} tidak tersedia.");
        }

        return $quotes[$code]['cost'];
    }

    public function label(string $serviceCode): string
    {
        $service = config("shipping.services.{$serviceCode}");

        return $service ? "{$serviceCode} — {$service['label']}" : $serviceCode;
    }

    public function eta(string $serviceCode): string
    {
        return config("shipping.services.{$serviceCode}.eta", '2–4 hari');
    }
}
