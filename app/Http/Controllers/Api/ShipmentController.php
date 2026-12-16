<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreShipmentRequest;
use App\Http\Resources\ShipmentResource;
use App\Http\Resources\ShipmentTrackResource;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\ShipmentService;
use App\Services\WebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class ShipmentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:REQUESTED,PICKED_UP,IN_TRANSIT,OUT_FOR_DELIVERY,DELIVERED,CANCELLED'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Shipment::query()
            ->with(['order', 'tracks'])
            ->when(
                ! $request->user()->isAdmin(),
                fn ($query) => $query->whereHas('order', fn ($query) => $query->where('user_id', $request->user()->id))
            )
            ->when(isset($validated['status']), fn ($query) => $query->where('status', $validated['status']))
            ->latest('requested_at');

        return ShipmentResource::collection($query->paginate($validated['per_page'] ?? 15)->withQueryString());
    }

    public function store(StoreShipmentRequest $request, ShipmentService $shipments): JsonResponse
    {
        $order = Order::findOrFail($request->integer('order_id'));
        $shipment = $shipments->request($order, $request->idempotencyKey());

        $status = $shipment->wasRecentlyCreated ? 201 : 200;

        return ShipmentResource::make($shipment->load(['order', 'tracks']))
            ->response()
            ->setStatusCode($status)
            ->header('Location', route('api.shipments.show', $shipment))
            ->header('Idempotent-Replayed', $shipment->wasRecentlyCreated ? 'false' : 'true');
    }

    public function show(Request $request, Shipment $shipment): ShipmentResource
    {
        Gate::authorize('view', $shipment);

        return ShipmentResource::make($shipment->load(['order', 'tracks']));
    }

    public function tracks(Request $request, Shipment $shipment): AnonymousResourceCollection
    {
        Gate::authorize('view', $shipment);

        return ShipmentTrackResource::collection($shipment->tracks()->get());
    }

    public function cancel(Request $request, Shipment $shipment, ShipmentService $shipments): ShipmentResource
    {
        Gate::authorize('cancel', $shipment);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:200'],
        ]);

        return ShipmentResource::make(
            $shipments->cancel($shipment, $validated['reason'])->load(['order', 'tracks'])
        );
    }

    public function simulate(Request $request, Shipment $shipment, ShipmentService $shipments, WebhookService $webhooks): JsonResponse
    {
        Gate::authorize('simulate', Shipment::class);

        $next = $shipments->nextStatus($shipment);

        if ($next === null) {
            return response()->json([
                'message' => 'Tidak ada status berikutnya untuk pengiriman ini.',
                'code' => 'NO_NEXT_STATUS',
            ], 409);
        }

        $payload = [
            'tracking_number' => $shipment->tracking_number,
            'status' => $next->value,
            'location' => $shipments->defaultLocation($next),
            'description' => $next->description(),
            'occurred_at' => now()->toIso8601String(),
        ];

        $raw = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $signature = 'sha256='.hash_hmac('sha256', $raw, config('shipping.webhook_secret'));

        $result = $webhooks->handle($raw, $signature, $request->ip());

        return response()->json([
            'data' => new ShipmentResource($shipment->refresh()->load(['order', 'tracks'])),
            'webhook' => $result,
        ], $result['status']);
    }
}
