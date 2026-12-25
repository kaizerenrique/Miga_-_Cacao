<?php

namespace App\Support;

use App\Models\PaymentMethod;

final class PaymentMethods
{
    /**
     * @var array<string, string>
     */
    public const TYPES = [
        PaymentMethod::TYPE_PAGO_MOVIL => 'Pago Móvil',
        PaymentMethod::TYPE_TRANSFER => 'Transferencia bancaria',
        PaymentMethod::TYPE_PAYPAL => 'PayPal',
        PaymentMethod::TYPE_BINANCE => 'Binance',
    ];

    /**
     * @var array<string, string>
     */
    public const DOCUMENT_TYPES = [
        'cedula' => 'Cédula',
        'rif' => 'RIF',
    ];

    /**
     * @var list<string>
     */
    public const SINGLE_CONFIG_TYPES = [
        PaymentMethod::TYPE_PAYPAL,
        PaymentMethod::TYPE_BINANCE,
    ];

    public static function typeLabel(string $type): string
    {
        return self::TYPES[$type] ?? $type;
    }

    public static function documentTypeLabel(string $type): string
    {
        return self::DOCUMENT_TYPES[$type] ?? $type;
    }

    public static function isSingleConfigType(string $type): bool
    {
        return in_array($type, self::SINGLE_CONFIG_TYPES, true);
    }
}
