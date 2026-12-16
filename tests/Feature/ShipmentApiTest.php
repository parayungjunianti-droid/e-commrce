<?php

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\User;

it('creates a shipment for a paid order (admin only)', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin@sulapa.id']);
    $token = $admin->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['status' => OrderStatus::Paid, 'courier_service' => 'REG']);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Idempotency-Key' => 'test-key-123',
    ])->postJson('/api/v1/shipments', ['order_id' => $order->id]);

    $response->assertStatus(201);
    $response->assertJsonStructure([
        'data' => ['tracking_number', 'status', 'service_code', 'shipping_cost'],
    ]);
    $this->assertStringStartsWith('LGC', $response->json('data.tracking_number'));
    $this->assertStringEndsWith('ID', $response->json('data.tracking_number'));
});

it('rejects shipment creation without admin role', function () {
    $user = User::factory()->create(['email' => 'customer@sulapa.id']);
    $token = $user->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['status' => OrderStatus::Paid]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->postJson('/api/v1/shipments', ['order_id' => $order->id]);

    $response->assertStatus(403);
});

it('returns idempotent response for same idempotency key', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin@sulapa.id']);
    $token = $admin->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['status' => OrderStatus::Paid, 'courier_service' => 'REG']);

    $first = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Idempotency-Key' => 'idem-key-999',
    ])->postJson('/api/v1/shipments', ['order_id' => $order->id]);
    $first->assertStatus(201);

    $second = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Idempotency-Key' => 'idem-key-999',
    ])->postJson('/api/v1/shipments', ['order_id' => $order->id]);
    $second->assertStatus(200);
    $second->assertJson(['data' => ['tracking_number' => $first->json('data.tracking_number')]]);
});

it('rejects duplicate shipment for same order', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin@sulapa.id']);
    $token = $admin->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['status' => OrderStatus::Paid, 'courier_service' => 'REG']);

    $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Idempotency-Key' => 'idem-key-unique',
    ])->postJson('/api/v1/shipments', ['order_id' => $order->id]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Idempotency-Key' => 'idem-key-other',
    ])->postJson('/api/v1/shipments', ['order_id' => $order->id]);

    $response->assertStatus(409);
});

it('rejects shipment creation for unpaid order', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin@sulapa.id']);
    $token = $admin->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['status' => OrderStatus::Pending]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Idempotency-Key' => 'idem-key-unpaid',
    ])->postJson('/api/v1/shipments', ['order_id' => $order->id]);

    $response->assertStatus(409);
});

it('cancels a requested shipment', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin@sulapa.id']);
    $token = $admin->createToken('test')->plainTextToken;
    $shipment = Shipment::factory()->create(['status' => ShipmentStatus::Requested]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->patchJson('/api/v1/shipments/'.$shipment->tracking_number.'/cancel', [
        'reason' => 'Test cancellation',
    ]);

    $response->assertStatus(200);
    $this->assertDatabaseHas('shipments', [
        'tracking_number' => $shipment->tracking_number,
        'status' => 'CANCELLED',
    ]);
});

it('rejects cancelling a non-requested shipment', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin@sulapa.id']);
    $token = $admin->createToken('test')->plainTextToken;
    $shipment = Shipment::factory()->create(['status' => ShipmentStatus::Delivered]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->patchJson('/api/v1/shipments/'.$shipment->tracking_number.'/cancel', [
        'reason' => 'Too late',
    ]);

    $response->assertStatus(409);
});

it('verifies valid webhook signature', function () {
    $shipment = Shipment::factory()->create(['status' => ShipmentStatus::Requested]);
    $payload = json_encode([
        'tracking_number' => $shipment->tracking_number,
        'status' => ShipmentStatus::PickedUp->value,
    ]);
    $signature = 'sha256='.hash_hmac('sha256', $payload, config('shipping.webhook_secret'));

    $response = $this->postJson('/api/v1/webhooks/shipping-status', json_decode($payload, true), [
        'X-Signature' => $signature,
        'Content-Type' => 'application/json',
    ]);

    $response->assertStatus(200);
    $this->assertDatabaseHas('shipments', [
        'tracking_number' => $shipment->tracking_number,
        'status' => 'PICKED_UP',
    ]);
});

it('rejects webhook with invalid signature', function () {
    $shipment = Shipment::factory()->create(['status' => ShipmentStatus::Requested]);

    $response = $this->postJson('/api/v1/webhooks/shipping-status', [
        'tracking_number' => $shipment->tracking_number,
        'status' => ShipmentStatus::PickedUp->value,
    ], [
        'X-Signature' => 'sha256=invalidsignature',
        'Content-Type' => 'application/json',
    ]);

    $response->assertStatus(401);
    $this->assertDatabaseHas('shipments', [
        'tracking_number' => $shipment->tracking_number,
        'status' => ShipmentStatus::Requested->value,
    ]);
});

it('rejects webhook with unknown tracking number', function () {
    $payload = json_encode([
        'tracking_number' => 'LGC9999999999ID',
        'status' => ShipmentStatus::PickedUp->value,
    ]);
    $signature = 'sha256='.hash_hmac('sha256', $payload, config('shipping.webhook_secret'));

    $response = $this->postJson('/api/v1/webhooks/shipping-status', json_decode($payload, true), [
        'X-Signature' => $signature,
    ]);

    $response->assertStatus(404);
});
