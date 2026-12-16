<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ShippingRateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingRateController extends Controller
{
    public function __invoke(Request $request, ShippingRateService $rates): JsonResponse
    {
        $validated = $request->validate([
            'weight_grams' => ['required', 'integer', 'min:1', 'max:50000'],
            'service' => ['nullable', 'in:REG,EXP'],
        ]);

        $quotes = $rates->quote((int) $validated['weight_grams']);

        if (isset($validated['service'])) {
            $quotes = [$validated['service'] => $quotes[$validated['service']]];
        }

        return response()->json([
            'data' => array_values($quotes),
            'meta' => [
                'weight_grams' => (int) $validated['weight_grams'],
                'currency' => 'IDR',
            ],
        ]);
    }
}
