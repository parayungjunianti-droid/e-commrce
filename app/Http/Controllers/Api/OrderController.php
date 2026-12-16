<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:pending,paid,shipped,delivered,cancelled'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Order::query()
            ->with(['items', 'shipment'])
            ->when(
                ! $request->user()->isAdmin(),
                fn ($query) => $query->where('user_id', $request->user()->id)
            )
            ->when(isset($validated['status']), fn ($query) => $query->where('status', $validated['status']))
            ->latest();

        return OrderResource::collection($query->paginate($validated['per_page'] ?? 15)->withQueryString());
    }

    public function store(StoreOrderRequest $request, OrderService $orders, CartService $cart): JsonResponse
    {
        Gate::authorize('create', Order::class);

        $order = $orders->place(
            $request->user(),
            $request->safe()->except('items'),
            $request->validated('items'),
        );

        if ($request->hasSession()) {
            $cart->clear();
        }

        return OrderResource::make($order->load(['items', 'shipment']))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('api.orders.show', $order));
    }

    public function show(Request $request, Order $order): OrderResource
    {
        Gate::authorize('view', $order);

        return OrderResource::make($order->load(['items', 'shipment.tracks']));
    }

    public function pay(Request $request, Order $order, OrderService $orders): OrderResource
    {
        Gate::authorize('pay', $order);

        return OrderResource::make($orders->markPaid($order)->load(['items', 'shipment']));
    }

    public function cancel(Request $request, Order $order, OrderService $orders): OrderResource
    {
        Gate::authorize('cancel', $order);

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:200'],
        ]);

        $reason = $validated['reason'] ?? 'Dibatalkan oleh '.($request->user()->isAdmin() ? 'admin toko' : 'pembeli');

        return OrderResource::make($orders->cancel($order, $reason)->load(['items', 'shipment']));
    }
}
