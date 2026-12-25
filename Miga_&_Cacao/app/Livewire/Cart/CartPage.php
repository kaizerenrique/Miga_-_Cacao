<?php

namespace App\Livewire\Cart;

use App\Services\BcvExchangeRate;
use App\Services\Cart;
use Livewire\Attributes\On;
use Livewire\Component;

class CartPage extends Component
{
    /**
     * @var array<int, int|string>
     */
    public array $quantities = [];

    public ?string $statusMessage = null;

    public function mount(): void
    {
        $this->syncQuantities();
    }

    #[On('cart-updated')]
    public function refreshFromEvent(): void
    {
        $this->syncQuantities();
    }

    public function increment(int $productId): void
    {
        $this->resetErrorBag();
        $this->statusMessage = null;

        $cart = app(Cart::class);
        $item = $cart->items()->firstWhere('id', $productId);
        $current = $cart->raw()[$productId] ?? 0;

        if (! $item) {
            return;
        }

        if ($current >= $item['max_quantity']) {
            $message = $item['product']->isMadeToOrder()
                ? 'Puedes pedir hasta 99 unidades de este producto.'
                : 'No hay más stock disponible para este producto.';

            $this->addError("quantities.{$productId}", $message);

            return;
        }

        $cart->update($productId, $current + 1);
        $this->syncQuantities();
        $this->dispatch('cart-updated');
    }

    public function decrement(int $productId): void
    {
        $this->resetErrorBag();
        $this->statusMessage = null;

        $cart = app(Cart::class);
        $current = $cart->raw()[$productId] ?? 0;

        if ($current <= 1) {
            return;
        }

        $cart->update($productId, $current - 1);
        $this->syncQuantities();
        $this->dispatch('cart-updated');
    }

    public function syncQuantity(int $productId): void
    {
        $this->resetErrorBag();
        $this->statusMessage = null;

        $cart = app(Cart::class);
        $item = $cart->items()->firstWhere('id', $productId);

        if (! $item) {
            return;
        }

        $requested = (int) ($this->quantities[$productId] ?? $item['quantity']);

        if ($requested > $item['max_quantity']) {
            $requested = $item['max_quantity'];
            $this->addError(
                "quantities.{$productId}",
                $item['product']->isMadeToOrder()
                    ? 'Puedes pedir hasta 99 unidades de este producto.'
                    : "Solo hay {$item['max_quantity']} unidad(es) disponibles.",
            );
        }

        if ($requested <= 0) {
            $cart->remove($productId);
            $this->statusMessage = 'Producto eliminado del carrito.';
        } else {
            $cart->update($productId, $requested);
        }

        $this->syncQuantities();
        $this->dispatch('cart-updated');
    }

    public function remove(int $productId): void
    {
        $this->resetErrorBag();

        app(Cart::class)->remove($productId);
        $this->syncQuantities();
        $this->statusMessage = 'Producto eliminado del carrito.';
        $this->dispatch('cart-updated');
    }

    private function syncQuantities(): void
    {
        $this->quantities = app(Cart::class)
            ->items()
            ->mapWithKeys(fn (array $item): array => [$item['id'] => $item['quantity']])
            ->all();
    }

    public function render()
    {
        $items = app(Cart::class)->items();
        $bcvRate = app(BcvExchangeRate::class)->current();
        $subtotalUsd = round((float) $items->sum(fn (array $item): float => $item['subtotal']), 2);

        return view('livewire.cart.cart-page', [
            'items' => $items,
            'subtotalUsd' => $subtotalUsd,
            'bcvRate' => $bcvRate,
            'subtotalBs' => $bcvRate === null ? null : round($subtotalUsd * $bcvRate, 2),
        ]);
    }
}
