<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku', 32)->unique();
            $table->text('description');
            $table->string('origin')->nullable();
            $table->string('roast', 32)->nullable();
            $table->string('notes')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('weight_grams');
            $table->unsignedInteger('stock')->default(0);
            $table->string('tone', 16)->default('clay');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['category_id', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
