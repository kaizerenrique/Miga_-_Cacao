<?php

namespace App\Livewire\Admin;

use App\Support\AdminPermissions;
use App\Support\StoreAddress;
use Illuminate\Support\Collection;
use Kaizerenrique\Venezuelageo\Rules\CiudadExists;
use Kaizerenrique\Venezuelageo\Rules\EstadoExists;
use Kaizerenrique\Venezuelageo\Rules\MunicipioExists;
use Kaizerenrique\Venezuelageo\Rules\ParroquiaExists;
use Kaizerenrique\Venezuelageo\Venezuelageo;
use Livewire\Attributes\Computed;
use Livewire\Component;

class StoreAddressForm extends Component
{
    public string $estadoId = '';

    public string $municipioId = '';

    public string $parroquiaId = '';

    public string $ciudadId = '';

    public string $addressLine = '';

    public string $addressReference = '';

    public bool $saved = false;

    public function mount(): void
    {
        $values = app(StoreAddress::class)->values();

        $this->estadoId = $values['estado_id'] ? (string) $values['estado_id'] : '';
        $this->municipioId = $values['municipio_id'] ? (string) $values['municipio_id'] : '';
        $this->parroquiaId = $values['parroquia_id'] ? (string) $values['parroquia_id'] : '';
        $this->ciudadId = $values['ciudad_id'] ? (string) $values['ciudad_id'] : '';
        $this->addressLine = $values['address_line'];
        $this->addressReference = $values['address_reference'];
    }

    #[Computed]
    public function estados(): Collection
    {
        return $this->geo()->estados();
    }

    #[Computed]
    public function municipios(): Collection
    {
        if (blank($this->estadoId)) {
            return Collection::make();
        }

        return $this->geo()->municipios($this->estadoId);
    }

    #[Computed]
    public function parroquias(): Collection
    {
        if (blank($this->municipioId)) {
            return Collection::make();
        }

        return $this->geo()->parroquias($this->municipioId);
    }

    #[Computed]
    public function ciudades(): Collection
    {
        if (blank($this->estadoId)) {
            return Collection::make();
        }

        return $this->geo()->ciudades($this->estadoId);
    }

    #[Computed]
    public function currentAddress(): array
    {
        return app(StoreAddress::class)->summary();
    }

    public function updated(string $property): void
    {
        $this->saved = false;
    }

    public function updatedEstadoId(): void
    {
        $this->municipioId = '';
        $this->parroquiaId = '';
        $this->ciudadId = '';

        unset($this->municipios, $this->parroquias, $this->ciudades);
    }

    public function updatedMunicipioId(): void
    {
        $this->parroquiaId = '';

        unset($this->parroquias);
    }

    public function save(StoreAddress $storeAddress): void
    {
        if (! auth()->user()?->can(AdminPermissions::SETTINGS_EDIT)) {
            abort(403);
        }

        $validated = $this->validate([
            'estadoId' => ['required', new EstadoExists],
            'municipioId' => ['required', new MunicipioExists($this->estadoId)],
            'parroquiaId' => ['nullable', new ParroquiaExists($this->municipioId)],
            'ciudadId' => ['nullable', new CiudadExists($this->estadoId)],
            'addressLine' => ['required', 'string', 'max:255'],
            'addressReference' => ['nullable', 'string', 'max:500'],
        ], [], [
            'estadoId' => 'estado',
            'municipioId' => 'municipio',
            'parroquiaId' => 'parroquia',
            'ciudadId' => 'ciudad',
            'addressLine' => 'dirección',
            'addressReference' => 'punto de referencia',
        ]);

        $storeAddress->save([
            'estado_id' => $validated['estadoId'],
            'municipio_id' => $validated['municipioId'],
            'parroquia_id' => $validated['parroquiaId'] ?? null,
            'ciudad_id' => $validated['ciudadId'] ?? null,
            'address_line' => $validated['addressLine'],
            'address_reference' => $validated['addressReference'] ?? null,
        ]);

        unset($this->currentAddress);
        $this->saved = true;
    }

    private function geo(): Venezuelageo
    {
        return app(Venezuelageo::class);
    }

    public function render()
    {
        return view('livewire.admin.store-address-form');
    }
}
