<?php

namespace App\Http\Resources;

use App\Models\Product;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'description' => $this->description,
            'origin' => $this->origin,
            'roast' => $this->roast,
            'notes' => $this->notes,
            'price' => $this->price,
            'price_formatted' => Money::format($this->price),
            'weight_grams' => $this->weight_grams,
            'stock' => $this->stock,
            'in_stock' => $this->stock > 0,
            'tone' => $this->tone,
            'is_featured' => $this->is_featured,
            'category' => $this->whenLoaded('category', fn (): array => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
