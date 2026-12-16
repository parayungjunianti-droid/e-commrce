<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;

class TrackingController extends Controller
{
    public function __invoke(string $trackingNumber): ShipmentResource
    {
        $shipment = Shipment::query()
            ->with(['order', 'tracks'])
            ->where('tracking_number', $trackingNumber)
            ->firstOrFail();

        return ShipmentResource::make($shipment);
    }
}
