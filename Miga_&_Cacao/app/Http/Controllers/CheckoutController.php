<?php

namespace App\Http\Controllers;

use App\Services\Cart;
use App\Support\StoreAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly Cart $cart,
        private readonly StoreAddress $storeAddress,
    ) {}

    public function index(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        return view('checkout.index', [
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }
}
