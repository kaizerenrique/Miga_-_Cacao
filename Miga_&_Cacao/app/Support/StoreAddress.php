<?php

namespace App\Support;

use App\Models\Setting;
use Kaizerenrique\Venezuelageo\Venezuelageo;

class StoreAddress
{
    public const KEY_ESTADO = 'store.estado_id';

    public const KEY_MUNICIPIO = 'store.municipio_id';

    public const KEY_PARROQUIA = 'store.parroquia_id';

    public const KEY_CIUDAD = 'store.ciudad_id';

    public const KEY_LINE = 'store.address_line';

    public const KEY_REFERENCE = 'store.address_reference';

    public function __construct(private readonly Venezuelageo $geo) {}

    /**
     * @return array{estado_id: ?int, municipio_id: ?int, parroquia_id: ?int, ciudad_id: ?int, address_line: string, address_reference: string}
     */
    public function values(): array
    {
        return [
            'estado_id' => $this->toInt(Setting::get(self::KEY_ESTADO)),
            'municipio_id' => $this->toInt(Setting::get(self::KEY_MUNICIPIO)),
            'parroquia_id' => $this->toInt(Setting::get(self::KEY_PARROQUIA)),
            'ciudad_id' => $this->toInt(Setting::get(self::KEY_CIUDAD)),
            'address_line' => trim((string) Setting::get(self::KEY_LINE, '')),
            'address_reference' => trim((string) Setting::get(self::KEY_REFERENCE, '')),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(array $data): void
    {
        $line = trim((string) ($data['address_line'] ?? ''));
        $reference = trim((string) ($data['address_reference'] ?? ''));

        Setting::setMany([
            self::KEY_ESTADO => $this->toInt($data['estado_id'] ?? null),
            self::KEY_MUNICIPIO => $this->toInt($data['municipio_id'] ?? null),
            self::KEY_PARROQUIA => $this->toInt($data['parroquia_id'] ?? null),
            self::KEY_CIUDAD => $this->toInt($data['ciudad_id'] ?? null),
            self::KEY_LINE => $line !== '' ? $line : null,
            self::KEY_REFERENCE => $reference !== '' ? $reference : null,
        ]);
    }

    /**
     * @return array{formatted: ?string, line: ?string, reference: ?string, parroquia: ?string, municipio: ?string, ciudad: ?string, estado: ?string}
     */
    public function summary(): array
    {
        $values = $this->values();

        $estado = $values['estado_id'] ? $this->geo->estado($values['estado_id']) : null;
        $municipio = $values['municipio_id'] ? $this->geo->municipio($values['municipio_id']) : null;
        $parroquia = $values['parroquia_id'] ? $this->geo->parroquia($values['parroquia_id']) : null;
        $ciudad = $values['ciudad_id'] ? $this->geo->ciudad($values['ciudad_id']) : null;

        $parts = array_values(array_filter([
            $values['address_line'] !== '' ? $values['address_line'] : null,
            $parroquia?->nombre,
            $municipio?->nombre,
            $ciudad?->nombre,
            $estado?->nombre,
        ]));

        return [
            'formatted' => $parts !== [] ? implode(', ', $parts) : null,
            'line' => $values['address_line'] !== '' ? $values['address_line'] : null,
            'reference' => $values['address_reference'] !== '' ? $values['address_reference'] : null,
            'parroquia' => $parroquia?->nombre,
            'municipio' => $municipio?->nombre,
            'ciudad' => $ciudad?->nombre,
            'estado' => $estado?->nombre,
        ];
    }

    public function formatted(): ?string
    {
        return $this->summary()['formatted'];
    }

    private function toInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (int) $value : null;
    }
}
