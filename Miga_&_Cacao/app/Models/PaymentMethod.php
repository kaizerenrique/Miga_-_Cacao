<?php

namespace App\Models;

use App\Support\PaymentMethods;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    public const TYPE_PAGO_MOVIL = 'pago_movil';

    public const TYPE_TRANSFER = 'transferencia';

    public const TYPE_PAYPAL = 'paypal';

    public const TYPE_BINANCE = 'binance';

    protected $fillable = [
        'type',
        'label',
        'config',
        'instructions',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'encrypted:array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<PaymentMethod>  $query
     * @return Builder<PaymentMethod>
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * @param  Builder<PaymentMethod>  $query
     * @return Builder<PaymentMethod>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function configValue(string $key, mixed $default = null): mixed
    {
        $config = $this->config ?? [];

        return $config[$key] ?? $default;
    }

    public function typeLabel(): string
    {
        return PaymentMethods::typeLabel($this->type);
    }

    public function displayLabel(): string
    {
        if (filled($this->label)) {
            return $this->label;
        }

        return $this->typeLabel();
    }
}
