<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __invoke(Request $request, CartService $cart): View|RedirectResponse
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('checkout', [
            'items' => $cart->items(),
            'subtotal' => $cart->subtotal(),
            'weight' => $cart->weightGrams(),
            'user' => $request->user(),
        ]);
    }
}
