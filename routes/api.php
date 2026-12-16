<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\ShippingRateController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function (): void {
    Route::post('/auth/token', AuthTokenController::class)
        ->middleware('throttle:5,1')
        ->name('auth.token');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/categories', CategoryController::class)->name('categories.index');
    Route::get('/shipping/rates', ShippingRateController::class)->name('shipping.rates');
    Route::get('/tracking/{trackingNumber}', TrackingController::class)->name('tracking.show');

    Route::post('/webhooks/shipping-status', WebhookController::class)
        ->middleware('throttle:webhooks')
        ->name('webhooks.shipping');

    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function (): void {
        Route::get('/me', ProfileController::class)->name('me');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
        Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
        Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
        Route::get('/shipments/{shipment}/tracks', [ShipmentController::class, 'tracks'])->name('shipments.tracks');
        Route::patch('/shipments/{shipment}/cancel', [ShipmentController::class, 'cancel'])->name('shipments.cancel');
        Route::post('/shipments/{shipment}/simulate-scan', [ShipmentController::class, 'simulate'])->name('shipments.simulate');
    });
});
