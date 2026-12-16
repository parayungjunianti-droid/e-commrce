<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:pending,paid,shipped,delivered,cancelled'],
            'q' => ['nullable', 'string', 'max:80'],
        ]);

        $orders = Order::query()
            ->with(['items', 'shipment', 'user'])
            ->when(isset($validated['status']), fn ($query) => $query->where('status', $validated['status']))
            ->when($validated['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('code', 'like', "%{$term}%")
                        ->orWhere('recipient_name', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'filters' => $validated]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items.product', 'shipment.tracks', 'user']),
        ]);
    }
}
