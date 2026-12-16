<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Shipping API (Logistic Cepat)
    |--------------------------------------------------------------------------
    |
    | The storefront consumes this REST API for rate quotes, shipment creation
    | and tracking. The webhook receiver shares the same secret as the courier
    | simulator so HMAC-SHA256 signatures can be verified end to end.
    |
    */

    'base_url' => env('SHIPPING_API_BASE_URL', env('APP_URL').'/api/v1'),

    'webhook_url' => env('SHIPPING_WEBHOOK_URL', env('APP_URL').'/api/v1/webhooks/shipping-status'),

    'webhook_secret' => env('SHIPPING_WEBHOOK_SECRET', 'sulapa-local-shared-secret'),

    'origin' => [
        'name' => 'Gudang Sulapa',
        'city' => 'Palopo',
        'address' => 'Jl. Andi Djemma No. 42, Palopo, Sulawesi Selatan',
    ],

    'services' => [
        'REG' => [
            'label' => 'Reguler',
            'eta' => '2–4 hari',
            'base' => 18000,
            'per_kg' => 6000,
        ],
        'EXP' => [
            'label' => 'Ekspres',
            'eta' => '1–2 hari',
            'base' => 32000,
            'per_kg' => 9000,
        ],
    ],

];
