<?php

namespace App\Models;

use App\Support\Currency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Product extends Model
{
    public const TYPE_INSUMO = 'insumo';

    public const TYPE_POR_ENCARGO = 'por_encargo';

    /**
     * @var array<string, string>
     */
    public const TYPES = [
        self::TYPE_INSUMO => 'Insumo',
        self::TYPE_POR_ENCARGO => 'Por encargo',
    ];

    protected $fillable = [
        'category_id',
        'type',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'unit',
        'stock',
        'image',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (blank($product->slug)) {
                $product->slug = static::generateUniqueSlug($product->name);
            }

            if (blank($product->type)) {
                $product->type = static::TYPE_INSUMO;
            }

            if ($product->type === static::TYPE_POR_ENCARGO) {
                $product->stock = null;
            }
        });

        static::updating(function (Product $product) {
            if ($product->type === static::TYPE_POR_ENCARGO) {
                $product->stock = null;
            }
        });
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function isMadeToOrder(): bool
    {
        return $this->type === self::TYPE_POR_ENCARGO;
    }

    public function tracksStock(): bool
    {
        return ! $this->isMadeToOrder();
    }

    public function isInStock(): bool
    {
        if ($this->isMadeToOrder()) {
            return true;
        }

        return (int) ($this->stock ?? 0) > 0;
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function stockStatusLabel(): string
    {
        if ($this->isMadeToOrder()) {
            return 'Hecho por encargo';
        }

        $stock = (int) ($this->stock ?? 0);

        if ($stock <= 0) {
            return 'Agotado';
        }

        $unit = filled($this->unit) ? " · {$this->unit}" : '';

        return "Disponible: {$stock}{$unit}";
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return Attribute<string, never>
     */
    public function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => Category::resolveImageUrl(
            $this->image,
            $this->category?->image,
        ));
    }

    public function formattedPrice(): string
    {
        return Currency::usd((float) $this->price);
    }

    public function formattedBolivarsPrice(?float $rate): ?string
    {
        if ($rate === null) {
            return null;
        }

        return Currency::bolivars((float) $this->price * $rate);
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'producto';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
