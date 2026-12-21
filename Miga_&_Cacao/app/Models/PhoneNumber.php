<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhoneNumber extends Model
{
    public const PREFIXES = ['0412', '0414', '0424', '0416', '0426'];

    protected $fillable = [
        'user_id',
        'prefix',
        'number',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return Attribute<string, never>
     */
    protected function fullNumber(): Attribute
    {
        return Attribute::get(fn (): string => $this->prefix.$this->number);
    }

    /**
     * @return Attribute<string, never>
     */
    protected function formattedNumber(): Attribute
    {
        return Attribute::get(fn (): string => $this->prefix.'-'.$this->number);
    }
}
