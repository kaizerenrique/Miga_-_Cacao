<?php

namespace App\Models;

use App\Support\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const STATUS_PENDING = 'pendiente';

    public const STATUS_PAYMENT_REVIEW = 'pago_en_revision';

    public const STATUS_PAYMENT_REJECTED = 'pago_rechazado';

    public const STATUS_PAID = 'pagado';

    public const STATUS_PREPARING = 'en_preparacion';

    public const STATUS_READY = 'listo';

    public const STATUS_SHIPPED = 'enviado';

    public const STATUS_DELIVERED = 'entregado';

    public const STATUS_CANCELLED = 'cancelado';

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_PENDING => 'Pendiente',
        self::STATUS_PAYMENT_REVIEW => 'Pago en revisión',
        self::STATUS_PAYMENT_REJECTED => 'Pago rechazado',
        self::STATUS_PAID => 'Pagado',
        self::STATUS_PREPARING => 'En preparación',
        self::STATUS_READY => 'Listo',
        self::STATUS_SHIPPED => 'Enviado',
        self::STATUS_DELIVERED => 'Entregado',
        self::STATUS_CANCELLED => 'Cancelado',
    ];

    public const DELIVERY_PICKUP = 'retiro';

    public const DELIVERY_COORDINATED = 'delivery';

    /**
     * @var array<string, string>
     */
    public const DELIVERY_TYPES = [
        self::DELIVERY_PICKUP => 'Retiro en tienda',
        self::DELIVERY_COORDINATED => 'Delivery coordinado',
    ];

    protected $fillable = [
        'number',
        'user_id',
        'status',
        'customer_name',
        'customer_email',
        'customer_phone_prefix',
        'customer_phone_number',
        'delivery_type',
        'delivery_address',
        'delivery_reference',
        'customer_notes',
        'admin_notes',
        'subtotal_usd',
        'total_usd',
        'exchange_rate',
        'total_bs',
        'cancelled_at',
        'stock_restored_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_usd' => 'decimal:2',
            'total_usd' => 'decimal:2',
            'exchange_rate' => 'decimal:2',
            'total_bs' => 'decimal:2',
            'cancelled_at' => 'datetime',
            'stock_restored_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany<OrderPayment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(OrderPayment::class);
    }

    /**
     * @return HasOne<OrderPayment, $this>
     */
    public function latestPayment(): HasOne
    {
        return $this->hasOne(OrderPayment::class)->latestOfMany();
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function deliveryTypeLabel(): string
    {
        return self::DELIVERY_TYPES[$this->delivery_type] ?? $this->delivery_type;
    }

    public function formattedTotalUsd(): string
    {
        return Currency::usd((float) $this->total_usd);
    }

    public function formattedTotalBs(): ?string
    {
        if ($this->total_bs === null) {
            return null;
        }

        return Currency::bolivars((float) $this->total_bs);
    }

    public function formattedExchangeRate(): ?string
    {
        if ($this->exchange_rate === null) {
            return null;
        }

        return Currency::bolivars((float) $this->exchange_rate);
    }

    public static function generateNumber(): string
    {
        $prefix = 'MC-'.now()->format('Ymd').'-';
        $sequence = static::query()
            ->where('number', 'like', $prefix.'%')
            ->lockForUpdate()
            ->count() + 1;

        do {
            $number = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $sequence++;
        } while (static::query()->where('number', $number)->exists());

        return $number;
    }
}
