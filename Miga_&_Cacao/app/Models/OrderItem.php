<?php

namespace App\Models;

use App\Support\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'name',
        'type',
        'unit',
        'price_usd',
        'quantity',
        'subtotal_usd',
    ];

    protected function casts(): array
    {
        return [
            'price_usd' => 'decimal:2',
            'quantity' => 'integer',
            'subtotal_usd' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function formattedPriceUsd(): string
    {
        return Currency::usd((float) $this->price_usd);
    }

    public function formattedSubtotalUsd(): string
    {
        return Currency::usd((float) $this->subtotal_usd);
    }

    public function formattedSubtotalBs(): ?string
    {
        $rate = $this->order?->exchange_rate;

        if ($rate === null) {
            return null;
        }

        return Currency::bolivars((float) $this->subtotal_usd * (float) $rate);
    }
}
