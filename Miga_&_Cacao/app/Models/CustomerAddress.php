<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Kaizerenrique\Venezuelageo\Venezuelageo;

class CustomerAddress extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'ciudad_id',
        'address_line',
        'address_reference',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'estado_id' => 'integer',
            'municipio_id' => 'integer',
            'parroquia_id' => 'integer',
            'ciudad_id' => 'integer',
            'is_default' => 'boolean',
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
     * @param  Builder<CustomerAddress>  $query
     * @return Builder<CustomerAddress>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderByDesc('is_default')
            ->orderBy('label')
            ->orderBy('id');
    }

    /**
     * @return array{formatted: string, line: string, reference: ?string, parroquia: ?string, municipio: ?string, ciudad: ?string, estado: ?string}
     */
    public function summary(): array
    {
        $geo = app(Venezuelageo::class);

        $estado = $this->estado_id ? $geo->estado($this->estado_id) : null;
        $municipio = $this->municipio_id ? $geo->municipio($this->municipio_id) : null;
        $parroquia = $this->parroquia_id ? $geo->parroquia($this->parroquia_id) : null;
        $ciudad = $this->ciudad_id ? $geo->ciudad($this->ciudad_id) : null;

        $parts = array_values(array_filter([
            $this->address_line,
            $parroquia?->nombre,
            $municipio?->nombre,
            $ciudad?->nombre,
            $estado?->nombre,
        ]));

        return [
            'formatted' => $parts !== [] ? implode(', ', $parts) : $this->address_line,
            'line' => $this->address_line,
            'reference' => filled($this->address_reference) ? $this->address_reference : null,
            'parroquia' => $parroquia?->nombre,
            'municipio' => $municipio?->nombre,
            'ciudad' => $ciudad?->nombre,
            'estado' => $estado?->nombre,
        ];
    }

    public function formatted(): string
    {
        return $this->summary()['formatted'];
    }

    public function displayLabel(): string
    {
        if (filled($this->label)) {
            return $this->label;
        }

        return $this->is_default ? 'Dirección principal' : 'Dirección de entrega';
    }
}
