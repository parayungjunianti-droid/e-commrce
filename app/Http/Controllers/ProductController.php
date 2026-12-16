<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'kategori' => ['nullable', 'string', 'max:80'],
            'urut' => ['nullable', 'in:baru,harga-rendah,harga-tinggi,nama'],
        ]);

        $products = Product::query()
            ->with('category')
            ->search($validated['q'] ?? null)
            ->when(
                isset($validated['kategori']),
                fn ($query) => $query->whereHas('category', fn ($query) => $query->where('slug', $validated['kategori']))
            )
            ->when(($validated['urut'] ?? null) === 'harga-rendah', fn ($query) => $query->orderBy('price'))
            ->when(($validated['urut'] ?? null) === 'harga-tinggi', fn ($query) => $query->orderByDesc('price'))
            ->when(($validated['urut'] ?? null) === 'nama', fn ($query) => $query->orderBy('name'))
            ->when(! in_array($validated['urut'] ?? null, ['harga-rendah', 'harga-tinggi', 'nama'], true), fn ($query) => $query->latest())
            ->paginate(9)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::withCount('products')->orderBy('name')->get(),
            'filters' => $validated,
        ]);
    }

    public function show(Product $product): View
    {
        $related = Product::query()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->inStock()
            ->take(3)
            ->get();

        return view('products.show', [
            'product' => $product->load('category'),
            'related' => $related,
        ]);
    }
}
