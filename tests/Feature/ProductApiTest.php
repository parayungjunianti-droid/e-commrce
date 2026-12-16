<?php

use App\Models\Category;
use App\Models\Product;

it('lists products with pagination', function () {
    Product::factory()->count(15)->create();

    $response = $this->getJson('/api/v1/products?per_page=50');

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'data',
        'links',
        'meta',
    ]);
    $response->assertJsonCount(15, 'data');
});

it('returns product detail by slug', function () {
    $product = Product::factory()->create(['slug' => 'kopi-terbaik']);

    $response = $this->getJson('/api/v1/products/kopi-terbaik');

    $response->assertStatus(200);
    $response->assertJson([
        'data' => [
            'slug' => 'kopi-terbaik',
            'id' => $product->id,
        ],
    ]);
});

it('returns 404 for unknown product slug', function () {
    $response = $this->getJson('/api/v1/products/tidak-ada');

    $response->assertStatus(404);
});

it('filters products by category', function () {
    $category = Category::factory()->create(['name' => 'Biji Kopi', 'slug' => 'biji-kopi']);
    Product::factory()->count(3)->create(['category_id' => $category->id]);
    Product::factory()->count(2)->create();

    $response = $this->getJson('/api/v1/products?category=biji-kopi&per_page=50');

    $response->assertStatus(200);
    $response->assertJsonCount(3, 'data');
});

it('lists categories with product counts', function () {
    Category::factory()->count(3)->create();

    $response = $this->getJson('/api/v1/categories');

    $response->assertStatus(200);
    $response->assertJsonCount(3, 'data');
});

it('returns shipping rates for a given weight', function () {
    $response = $this->getJson('/api/v1/shipping/rates?weight_grams=500');

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'data' => [
            0 => ['code', 'label', 'eta', 'cost', 'currency'],
            1 => ['code', 'label', 'eta', 'cost', 'currency'],
        ],
        'meta',
    ]);
    $response->assertJsonCount(2, 'data');
});

it('validates shipping rates weight parameter', function () {
    $response = $this->getJson('/api/v1/shipping/rates?weight_grams=abc');

    $response->assertStatus(422);
});
