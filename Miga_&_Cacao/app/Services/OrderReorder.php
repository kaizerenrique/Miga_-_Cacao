<?php

namespace App\Services;

use App\Models\Order;

class OrderReorder
{
    public function __construct(private readonly Cart $cart) {}

    /**
     * Add the still available items of a previous order to the cart.
     *
     * @return array{added: int, adjusted: list<string>, skipped: list<string>}
     */
    public function repeat(Order $order): array
    {
        $order->loadMissing('items.product');

        $added = 0;
        $adjusted = [];
        $skipped = [];

        foreach ($order->items as $item) {
            $product = $item->product;

            if (! $product || ! $product->is_active) {
                $skipped[] = $item->name;

                continue;
            }

            $maxQuantity = $this->cart->maxQuantity($product);
            $inCart = $this->cart->raw()[$product->id] ?? 0;
            $available = max(0, $maxQuantity - $inCart);

            if ($available <= 0) {
                $skipped[] = $product->name;

                continue;
            }

            $desired = max(1, (int) $item->quantity);
            $quantity = min($desired, $available);

            if ($quantity < $desired) {
                $adjusted[] = $product->name;
            }

            $this->cart->add($product, $quantity);
            $added++;
        }

        return [
            'added' => $added,
            'adjusted' => array_values(array_unique($adjusted)),
            'skipped' => array_values(array_unique($skipped)),
        ];
    }
}
