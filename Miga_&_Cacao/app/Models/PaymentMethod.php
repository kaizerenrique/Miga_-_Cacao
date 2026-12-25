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

    /**
     * Public payment details that are safe to show to customers and snapshot
     * into an order. Secrets such as API credentials are never included.
     *
     * @return array<string, mixed>
     */
    public function publicConfig(): array
    {
        $config = $this->config ?? [];

        return match ($this->type) {
            self::TYPE_PAGO_MOVIL => [
                'bank_code' => $config['bank_code'] ?? null,
                'phone_prefix' => $config['phone_prefix'] ?? null,
                'phone_number' => $config['phone_number'] ?? null,
                'document_type' => $config['document_type'] ?? null,
                'document_number' => $config['document_number'] ?? null,
                'holder_name' => $config['holder_name'] ?? null,
            ],
            self::TYPE_TRANSFER => [
                'bank_code' => $config['bank_code'] ?? null,
                'account_number' => $config['account_number'] ?? null,
                'document_type' => $config['document_type'] ?? null,
                'document_number' => $config['document_number'] ?? null,
                'holder_name' => $config['holder_name'] ?? null,
            ],
            self::TYPE_PAYPAL => [
                'email' => $config['email'] ?? null,
                'mode' => $config['mode'] ?? 'sandbox',
            ],
            self::TYPE_BINANCE => [
                'pay_id' => $config['pay_id'] ?? null,
                'recipient_name' => $config['recipient_name'] ?? null,
            ],
            default => [],
        };
    }
}
