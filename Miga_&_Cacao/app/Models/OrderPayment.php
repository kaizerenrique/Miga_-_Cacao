<?php

namespace App\Models;

use App\Support\PaymentMethods;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class OrderPayment extends Model
{
    public const STATUS_PENDING = 'pendiente';

    public const STATUS_IN_REVIEW = 'en_revision';

    public const STATUS_APPROVED = 'aprobado';

    public const STATUS_REJECTED = 'rechazado';

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_PENDING => 'Pendiente',
        self::STATUS_IN_REVIEW => 'En revisión',
        self::STATUS_APPROVED => 'Aprobado',
        self::STATUS_REJECTED => 'Rechazado',
    ];

    protected $fillable = [
        'order_id',
        'payment_method_id',
        'type',
        'label',
        'status',
        'verified_at',
        'verified_by',
        'review_notes',
        'reference',
        'proof_path',
        'amount_usd',
        'amount_bs',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'amount_usd' => 'decimal:2',
            'amount_bs' => 'decimal:2',
            'details' => 'array',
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
     * @return BelongsTo<PaymentMethod, $this>
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function typeLabel(): string
    {
        return PaymentMethods::typeLabel($this->type);
    }

    public function detail(string $key, mixed $default = null): mixed
    {
        $details = $this->details ?? [];

        return $details[$key] ?? $default;
    }

    public function proofUrl(): ?string
    {
        if (blank($this->proof_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->proof_path);
    }
}
