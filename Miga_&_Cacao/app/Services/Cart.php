<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    private const SESSION_KEY = 'cart.items';

    private const MAX_MADE_TO_ORDER_QUANTITY = 99;

    /**
     * @return array<int, int>
     */
    public function raw(): array
    {
        $raw = session()->get(self::SESSION_KEY, []);

        if (! is_array($raw)) {
            return [];
        }

        $items = [];

        foreach ($raw as $productId => $quantity) {
            $productId = (int) $productId;
            $quantity = (int) $quantity;

            if ($productId > 0 && $quantity > 0) {
                $items[$productId] = $quantity;
            }
        }

        return $items;
    }

    /**
     * @param  array<int, int>  $items
     */
    public function put(array $items): void
    {
        if ($items === []) {
            session()->forget(self::SESSION_KEY);

            return;
        }

        session()->put(self::SESSION_KEY, $items);
    }

    public function add(Product $product, int $quantity = 1): int
    {
        if (! $product->is_active) {
            return 0;
        }

        $items = $this->raw();
        $quantity = max(1, $quantity);

        $items[$product->id] = $this->clampToAvailable(
            $product,
            ($items[$product->id] ?? 0) + $quantity,
        );

        if ($items[$product->id] <= 0) {
            unset($items[$product->id]);
        }

        $this->put($items);

        return $items[$product->id] ?? 0;
    }

    public function update(int $productId, int $quantity): void
    {
        $items = $this->raw();

        if (! array_key_exists($productId, $items)) {
            return;
        }

        $product = Product::query()->find($productId);

        if (! $product || ! $product->is_active) {
            unset($items[$productId]);
            $this->put($items);

            return;
        }

        $quantity = $this->clampToAvailable($product, $quantity);

        if ($quantity <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = $quantity;
        }

        $this->put($items);
    }

    public function remove(int $productId): void
    {
        $items = $this->raw();
        unset($items[$productId]);
        $this->put($items);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return (int) $this->items()->sum(fn (array $item): int => $item['quantity']);
    }

    public function isEmpty(): bool
    {
        return $this->items()->isEmpty();
    }

    public function subtotalUsd(): float
    {
        return round((float) $this->items()->sum(fn (array $item): float => $item['subtotal']), 2);
    }

    /**
     * @return Collection<int, array{id: int, product: Product, quantity: int, unit_price: float, subtotal: float, max_quantity: int, stock_warning: bool}>
     */
    public function items(): Collection
    {
        $raw = $this->raw();

        if ($raw === []) {
            return Collection::make();
        }

        $products = Product::query()
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        $items = Collection::make();
        $dirty = false;

        foreach ($raw as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product || ! $product->is_active) {
                unset($raw[$productId]);
                $dirty = true;

                continue;
            }

            $maxQuantity = $this->maxQuantity($product);

            $items->push([
                'id' => $product->id,
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => (float) $product->price,
                'subtotal' => round((float) $product->price * $quantity, 2),
                'max_quantity' => $maxQuantity,
                'stock_warning' => $quantity > $maxQuantity,
            ]);
        }

        if ($dirty) {
            $this->put($raw);
        }

        return $items;
    }

    public function maxQuantity(Product $product): int
    {
        if ($product->isMadeToOrder()) {
            return self::MAX_MADE_TO_ORDER_QUANTITY;
        }

        return max(0, (int) ($product->stock ?? 0));
    }

    private function clampToAvailable(Product $product, int $quantity): int
    {
        return min(max(0, $quantity), $this->maxQuantity($product));
    }
}
