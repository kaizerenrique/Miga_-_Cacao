<?php

namespace App\Livewire\Cart;

use App\Models\Product;
use App\Services\BcvExchangeRate;
use App\Services\Cart;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ProductPurchase extends Component
{
    #[Locked]
    public Product $product;

    public int $quantity = 1;

    public ?string $statusMessage = null;

    public function mount(Product $product): void
    {
        $this->product = $product;
        $this->quantity = $product->isInStock() ? 1 : 0;
    }

    public function addToCart(): void
    {
        $this->resetErrorBag();
        $this->statusMessage = null;

        $cart = app(Cart::class);
        $product = $this->product->fresh();

        if (! $product || ! $product->is_active) {
            $this->addError('quantity', 'Este producto ya no está disponible.');

            return;
        }

        if (! $product->isInStock()) {
            $this->addError('quantity', 'Este producto está agotado.');

            return;
        }

        $maxQuantity = $cart->maxQuantity($product);
        $current = $cart->raw()[$product->id] ?? 0;
        $remaining = max(0, $maxQuantity - $current);

        if ($remaining <= 0) {
            $this->addError('quantity', 'Ya tienes todo el stock disponible en tu carrito.');

            return;
        }

        $this->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$remaining],
        ], [
            'quantity.max' => 'Solo puedes agregar :max unidad(es) más de este producto.',
            'quantity.min' => 'Selecciona al menos una unidad.',
        ], [
            'quantity' => 'cantidad',
        ]);

        $cart->add($product, $this->quantity);

        $this->product = $product;
        $this->quantity = 1;
        $this->statusMessage = 'Producto agregado al carrito.';
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $cart = app(Cart::class);
        $bcvRate = app(BcvExchangeRate::class)->current();
        $maxQuantity = $cart->maxQuantity($this->product);
        $inCart = $cart->raw()[$this->product->id] ?? 0;

        return view('livewire.cart.product-purchase', [
            'bcvRate' => $bcvRate,
            'bsPrice' => $this->product->formattedBolivarsPrice($bcvRate),
            'inStock' => $this->product->isInStock(),
            'maxQuantity' => $maxQuantity,
            'inCart' => $inCart,
            'remaining' => max(0, $maxQuantity - $inCart),
        ]);
    }
}
