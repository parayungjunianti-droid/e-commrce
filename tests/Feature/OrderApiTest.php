<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

it('creates an order with authentication', function () {
    $user = User::factory()->create(['email' => 'hira@sulapa.id', 'password' => 'password']);
    $token = $user->createToken('test')->plainTextToken;
    $product = Product::factory()->create(['price' => 100000, 'stock' => 10, 'weight_grams' => 250]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->postJson('/api/v1/orders', [
        'recipient_name' => 'Hira Saputra',
        'recipient_phone' => '081234567890',
        'address' => 'Jl. Sawerigading 18',
        'city' => 'Makassar',
        'postal_code' => '90111',
        'courier_service' => 'REG',
        'payment_method' => 'transfer',
        'items' => [['product_id' => $product->id, 'quantity' => 2]],
    ]);

    $response->assertStatus(201);
    $response->assertJsonStructure([
        'data' => ['id', 'code', 'status', 'total', 'items'],
    ]);
});

it('rejects order creation without authentication', function () {
    $response = $this->postJson('/api/v1/orders', []);

    $response->assertStatus(401);
});

it('validates order creation input', function () {
    $user = User::factory()->create(['email' => 'hira@sulapa.id', 'password' => 'password']);
    $token = $user->createToken('test')->plainTextToken;

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->postJson('/api/v1/orders', [
        'recipient_name' => '',
        'items' => [],
    ]);

    $response->assertStatus(422);
    $response->assertJsonValidationErrors(['recipient_name', 'items']);
});

it('allows only the owner or admin to view an order', function () {
    $owner = User::factory()->create(['email' => 'owner@sulapa.id']);
    $other = User::factory()->create(['email' => 'other@sulapa.id']);
    $order = Order::factory()->create(['user_id' => $owner->id]);

    $response = $this->actingAs($other)->getJson('/api/v1/orders/'.$order->id);

    $response->assertStatus(403);
});

it('allows admin to view any order', function () {
    $admin = User::factory()->admin()->create(['email' => 'admin@sulapa.id']);
    $order = Order::factory()->create();

    $response = $this->actingAs($admin)->getJson('/api/v1/orders/'.$order->id);

    $response->assertStatus(200);
});

it('marks a pending order as paid', function () {
    $user = User::factory()->create(['email' => 'hira@sulapa.id']);
    $token = $user->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => OrderStatus::Pending]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->postJson('/api/v1/orders/'.$order->id.'/pay');

    $response->assertStatus(200);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'paid']);
});

it('rejects paying an already paid order', function () {
    $user = User::factory()->create(['email' => 'hira@sulapa.id']);
    $token = $user->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => OrderStatus::Paid]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->postJson('/api/v1/orders/'.$order->id.'/pay');

    $response->assertStatus(409);
});

it('cancels a pending order', function () {
    $user = User::factory()->create(['email' => 'hira@sulapa.id']);
    $token = $user->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => OrderStatus::Pending]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->postJson('/api/v1/orders/'.$order->id.'/cancel');

    $response->assertStatus(200);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
});

it('rejects cancelling a delivered order', function () {
    $user = User::factory()->create(['email' => 'hira@sulapa.id']);
    $token = $user->createToken('test')->plainTextToken;
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => OrderStatus::Delivered]);

    $response = $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
    ])->postJson('/api/v1/orders/'.$order->id.'/cancel');

    $response->assertStatus(409);
});
