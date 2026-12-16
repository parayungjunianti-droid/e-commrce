<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shipment;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Product::query()
            ->with('category')
            ->inStock()
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get();

        return view('home', [
            'featured' => $featured,
            'categories' => Category::withCount('products')->orderBy('name')->get(),
            'productCount' => Product::count(),
            'latestShipment' => Shipment::query()
                ->with(['order', 'tracks'])
                ->whereNot('status', 'CANCELLED')
                ->latest('requested_at')
                ->first(),
        ]);
    }
}
