<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $shipment = null;

        if ($request->filled('resi')) {
            $shipment = Shipment::query()
                ->with(['order', 'tracks'])
                ->where('tracking_number', strtoupper(trim((string) $request->query('resi'))))
                ->first();
        }

        return view('tracking.index', [
            'shipment' => $shipment,
            'resi' => $request->query('resi'),
        ]);
    }

    public function show(Shipment $shipment): View
    {
        return view('tracking.show', [
            'shipment' => $shipment->load(['order', 'tracks']),
        ]);
    }
}
