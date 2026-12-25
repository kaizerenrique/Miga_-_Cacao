<?php

namespace App\Livewire\Cart;

use App\Services\Cart;
use Livewire\Attributes\On;
use Livewire\Component;

class CartIndicator extends Component
{
    #[On('cart-updated')]
    public function refreshCart(): void
    {
        //
    }

    public function render()
    {
        return view('livewire.cart.cart-indicator', [
            'count' => app(Cart::class)->count(),
        ]);
    }
}
