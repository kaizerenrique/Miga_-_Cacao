<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (blank($category->slug)) {
                $category->slug = static::generateUniqueSlug($category->name);
            }
        });
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return Attribute<string, never>
     */
    public function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => static::resolveImageUrl($this->image, 'images/landing/category-insumos.jpg'));
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'categoria';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    public static function resolveImageUrl(?string $image, ?string $fallback = null): string
    {
        if (filled($image)) {
            if (file_exists(public_path($image))) {
                return asset($image);
            }

            if (Storage::disk('public')->exists($image)) {
                return Storage::disk('public')->url($image);
            }
        }

        return $fallback ? asset($fallback) : asset('images/brand/'.rawurlencode('logotipo oficial para Miga & Cacao.png'));
    }

    public static function deleteStoredImage(?string $image): void
    {
        if (filled($image) && ! str_starts_with($image, 'images/')) {
            Storage::disk('public')->delete($image);
        }
    }
}
