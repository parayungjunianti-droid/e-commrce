<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('tracking_number', 24)->unique();
            $table->string('service_code', 8)->default('REG');
            $table->string('status', 24)->default('REQUESTED')->index();
            $table->unsignedInteger('shipping_cost');
            $table->unsignedInteger('weight_grams');
            $table->string('idempotency_key', 64)->nullable()->unique();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();
            $table->timestamps();

            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
