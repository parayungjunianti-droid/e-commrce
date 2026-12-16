<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:REQUESTED,PICKED_UP,IN_TRANSIT,OUT_FOR_DELIVERY,DELIVERED,CANCELLED'],
            'q' => ['nullable', 'string', 'max:80'],
        ]);

        $shipments = Shipment::query()
            ->with(['order', 'tracks'])
            ->when(isset($validated['status']), fn ($query) => $query->where('status', $validated['status']))
            ->when($validated['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('tracking_number', 'like', "%{$term}%")
                        ->orWhereHas('order', fn ($query) => $query->where('code', 'like', "%{$term}%"));
                });
            })
            ->latest('requested_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.shipments.index', ['shipments' => $shipments, 'filters' => $validated]);
    }

    public function show(Shipment $shipment): View
    {
        return view('admin.shipments.show', [
            'shipment' => $shipment->load(['order.items', 'tracks']),
        ]);
    }

    public function label(Shipment $shipment): View
    {
        return view('admin.shipments.label', [
            'shipment' => $shipment->load('order.items'),
        ]);
    }
}
