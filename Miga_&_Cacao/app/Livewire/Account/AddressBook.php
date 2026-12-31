<?php

namespace App\Livewire\Account;

use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Kaizerenrique\Venezuelageo\Rules\CiudadExists;
use Kaizerenrique\Venezuelageo\Rules\EstadoExists;
use Kaizerenrique\Venezuelageo\Rules\MunicipioExists;
use Kaizerenrique\Venezuelageo\Rules\ParroquiaExists;
use Kaizerenrique\Venezuelageo\Venezuelageo;
use Livewire\Attributes\Computed;
use Livewire\Component;

class AddressBook extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $label = '';

    public string $estadoId = '';

    public string $municipioId = '';

    public string $parroquiaId = '';

    public string $ciudadId = '';

    public string $addressLine = '';

    public string $addressReference = '';

    public bool $isDefault = false;

    public ?string $statusMessage = null;

    /**
     * @return Collection<int, CustomerAddress>
     */
    #[Computed]
    public function addresses(): Collection
    {
        $user = auth()->user();

        if (! $user) {
            return Collection::make();
        }

        return $user->addresses()->ordered()->get();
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

    public function openCreate(): void
    {
        $this->resetForm();
        $this->isDefault = ! $this->addresses->contains('is_default', true);
        $this->showForm = true;
        $this->statusMessage = null;
    }

    public function openEdit(int $id): void
    {
        $address = $this->findOwnedAddress($id);

        $this->resetForm();
        $this->fillForm($address);
        $this->editingId = $address->id;
        $this->showForm = true;
        $this->statusMessage = null;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->resetValidation();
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

    public function save(): void
    {
        $user = $this->requireUser();

        $address = $this->editingId ? $this->findOwnedAddress($this->editingId) : null;

        $validated = $this->validate([
            'label' => ['nullable', 'string', 'max:100'],
            'estadoId' => ['required', new EstadoExists],
            'municipioId' => ['required', new MunicipioExists($this->estadoId)],
            'parroquiaId' => ['nullable', new ParroquiaExists($this->municipioId)],
            'ciudadId' => ['nullable', new CiudadExists($this->estadoId)],
            'addressLine' => ['required', 'string', 'max:255'],
            'addressReference' => ['nullable', 'string', 'max:500'],
            'isDefault' => ['boolean'],
        ], [], [
            'label' => 'alias',
            'estadoId' => 'estado',
            'municipioId' => 'municipio',
            'parroquiaId' => 'parroquia',
            'ciudadId' => 'ciudad',
            'addressLine' => 'dirección',
            'addressReference' => 'punto de referencia',
            'isDefault' => 'dirección principal',
        ]);

        $label = trim((string) ($validated['label'] ?? ''));
        $reference = trim((string) ($validated['addressReference'] ?? ''));
        $shouldBeDefault = (bool) $this->isDefault || ! $user->addresses()->exists();

        $data = [
            'label' => $label !== '' ? $label : null,
            'estado_id' => (int) $validated['estadoId'],
            'municipio_id' => (int) $validated['municipioId'],
            'parroquia_id' => filled($validated['parroquiaId'] ?? null) ? (int) $validated['parroquiaId'] : null,
            'ciudad_id' => filled($validated['ciudadId'] ?? null) ? (int) $validated['ciudadId'] : null,
            'address_line' => trim($validated['addressLine']),
            'address_reference' => $reference !== '' ? $reference : null,
            'is_default' => $shouldBeDefault,
        ];

        DB::transaction(function () use ($address, $user, $data) {
            if ($data['is_default']) {
                $user->addresses()
                    ->when($address, fn ($query) => $query->whereKeyNot($address->id))
                    ->update(['is_default' => false]);
            }

            if ($address) {
                $address->update($data);
            } else {
                $user->addresses()->create($data);
            }

            $this->ensureDefaultExists($user);
        });

        $this->statusMessage = $address
            ? 'Dirección actualizada correctamente.'
            : 'Dirección agregada correctamente.';

        $this->closeForm();
        unset($this->addresses);
    }

    public function delete(int $id): void
    {
        $user = $this->requireUser();
        $address = $this->findOwnedAddress($id);

        DB::transaction(function () use ($address, $user) {
            $address->delete();
            $this->ensureDefaultExists($user);
        });

        if ($this->editingId === $id) {
            $this->closeForm();
        }

        $this->statusMessage = 'Dirección eliminada correctamente.';
        unset($this->addresses);
    }

    public function setDefault(int $id): void
    {
        $user = $this->requireUser();
        $address = $this->findOwnedAddress($id);

        DB::transaction(function () use ($address, $user) {
            $user->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        $this->statusMessage = 'Dirección principal actualizada.';
        unset($this->addresses);
    }

    private function fillForm(CustomerAddress $address): void
    {
        $this->label = (string) ($address->label ?? '');
        $this->estadoId = (string) $address->estado_id;
        $this->municipioId = (string) $address->municipio_id;
        $this->parroquiaId = $address->parroquia_id ? (string) $address->parroquia_id : '';
        $this->ciudadId = $address->ciudad_id ? (string) $address->ciudad_id : '';
        $this->addressLine = (string) $address->address_line;
        $this->addressReference = (string) ($address->address_reference ?? '');
        $this->isDefault = (bool) $address->is_default;
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId',
            'label',
            'estadoId',
            'municipioId',
            'parroquiaId',
            'ciudadId',
            'addressLine',
            'addressReference',
            'isDefault',
        ]);

        $this->resetValidation();
    }

    private function ensureDefaultExists(User $user): void
    {
        if ($user->addresses()->where('is_default', true)->exists()) {
            return;
        }

        $first = $user->addresses()->orderBy('id')->first();

        if ($first) {
            $first->update(['is_default' => true]);
        }
    }

    private function findOwnedAddress(int $id): CustomerAddress
    {
        $address = $this->requireUser()->addresses()->find($id);

        if (! $address) {
            abort(404);
        }

        return $address;
    }

    private function requireUser(): User
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        return $user;
    }

    private function geo(): Venezuelageo
    {
        return app(Venezuelageo::class);
    }

    public function render()
    {
        return view('livewire.account.address-book');
    }
}
