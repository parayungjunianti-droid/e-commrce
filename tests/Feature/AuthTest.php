<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('issues a bearer token with valid credentials', function () {
    User::factory()->create([
        'email' => 'hira@sulapa.id',
        'password' => Hash::make('password'),
    ]);

    $response = $this->postJson('/api/v1/auth/token', [
        'email' => 'hira@sulapa.id',
        'password' => 'password',
        'device_name' => 'test-device',
    ]);

    $response->assertStatus(201);
    $response->assertJsonStructure([
        'data' => ['token', 'token_type', 'user'],
    ]);
    $response->assertJson(['data' => ['token_type' => 'Bearer']]);
});

it('rejects token request with invalid credentials', function () {
    $response = $this->postJson('/api/v1/auth/token', [
        'email' => 'hira@sulapa.id',
        'password' => 'wrong-password',
    ]);

    $response->assertStatus(422);
});

it('rejects token request with missing email', function () {
    $response = $this->postJson('/api/v1/auth/token', [
        'password' => 'password',
    ]);

    $response->assertStatus(422);
});

it('applies rate limit to token endpoint', function () {
    User::factory()->create([
        'email' => 'hira@sulapa.id',
        'password' => Hash::make('password'),
    ]);

    for ($i = 0; $i < 6; $i++) {
        $this->postJson('/api/v1/auth/token', [
            'email' => 'hira@sulapa.id',
            'password' => 'wrong',
        ]);
    }

    $response = $this->postJson('/api/v1/auth/token', [
        'email' => 'hira@sulapa.id',
        'password' => 'wrong',
    ]);

    $response->assertStatus(429);
});
