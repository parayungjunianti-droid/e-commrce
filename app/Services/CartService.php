<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart';

    /**
     * @return Collection<int, array{product: Product, quantity: int, line_total: int}>
     */
    public function items(): Collection
    {
        $cart = session()->get(self::SESSION_KEY, []);

        if ($cart === []) {
            return collect();
        }

        $products = Product::query()
            ->with('category')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->filter(fn (int $quantity, int $id): bool => $products->has($id))
            ->map(fn (int $quantity, int $id): array => [
                'product' => $products->get($id),
                'quantity' => (int) $quantity,
                'line_total' => (int) $products->get($id)->price * (int) $quantity,
            ])
            ->values();
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $cart = session()->get(self::SESSION_KEY, []);
        $current = (int) ($cart[$product->id] ?? 0);
        $quantity = max(1, $quantity);
        $cart[$product->id] = min($current + $quantity, max(1, $product->stock));

        session()->put(self::SESSION_KEY, $cart);
    }

    public function update(Product $product, int $quantity): void
    {
        $cart = session()->get(self::SESSION_KEY, []);

        if ($quantity <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($quantity, max(1, $product->stock));
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(Product $product): void
    {
        $cart = session()->get(self::SESSION_KEY, []);
        unset($cart[$product->id]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function subtotal(): int
    {
        return (int) $this->items()->sum('line_total');
    }

    public function weightGrams(): int
    {
        return (int) $this->items()->sum(
            fn (array $item): int => (int) $item['product']->weight_grams * $item['quantity']
        );
    }

    public function count(): int
    {
        return (int) $this->items()->sum('quantity');
    }

    public function isEmpty(): bool
    {
        return $this->items()->isEmpty();
    }
}
