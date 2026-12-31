<?php

namespace Tests\Feature;

use App\Livewire\Account\AddressBook;
use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AddressBookTest extends TestCase
{
    use RefreshDatabase;

    private function fillAddress($component, array $overrides = [])
    {
        return $component
            ->set('label', $overrides['label'] ?? 'Casa')
            ->set('estadoId', $overrides['estadoId'] ?? '24')
            ->set('municipioId', $overrides['municipioId'] ?? '462')
            ->set('parroquiaId', $overrides['parroquiaId'] ?? '1117')
            ->set('ciudadId', $overrides['ciudadId'] ?? '149')
            ->set('addressLine', $overrides['addressLine'] ?? 'Av. Principal, local 1')
            ->set('addressReference', $overrides['addressReference'] ?? 'Frente a la plaza')
            ->set('isDefault', $overrides['isDefault'] ?? false);
    }

    public function test_client_can_add_first_address_and_it_becomes_default(): void
    {
        $user = User::factory()->create();

        $this->fillAddress(Livewire::actingAs($user)->test(AddressBook::class)->call('openCreate'))
            ->assertSet('showForm', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showForm', false)
            ->assertSet('statusMessage', 'Dirección agregada correctamente.');

        $address = CustomerAddress::query()->where('user_id', $user->id)->firstOrFail();

        $this->assertSame('Casa', $address->label);
        $this->assertSame(24, $address->estado_id);
        $this->assertSame(462, $address->municipio_id);
        $this->assertSame(1117, $address->parroquia_id);
        $this->assertSame(149, $address->ciudad_id);
        $this->assertSame('Av. Principal, local 1', $address->address_line);
        $this->assertSame('Frente a la plaza', $address->address_reference);
        $this->assertTrue($address->is_default);
        $this->assertSame(
            'Av. Principal, local 1, Altagracia, Libertador, Caracas, Distrito Capital',
            $address->formatted(),
        );
        $this->assertSame('Casa', $address->displayLabel());
    }

    public function test_new_default_address_unsets_previous_default(): void
    {
        $user = User::factory()->create();

        $component = Livewire::actingAs($user)->test(AddressBook::class);

        $this->fillAddress($component->call('openCreate'), ['label' => 'Casa', 'isDefault' => false])
            ->call('save')
            ->assertHasNoErrors();

        $first = CustomerAddress::query()->where('label', 'Casa')->firstOrFail();

        $this->fillAddress($component->call('openCreate'), [
            'label' => 'Oficina',
            'addressLine' => 'Torre Norte, piso 4',
            'isDefault' => true,
        ])->call('save')->assertHasNoErrors();

        $second = CustomerAddress::query()->where('label', 'Oficina')->firstOrFail();

        $this->assertFalse($first->fresh()->is_default);
        $this->assertTrue($second->fresh()->is_default);

        $component->call('setDefault', $first->id)->assertSet('statusMessage', 'Dirección principal actualizada.');

        $this->assertTrue($first->fresh()->is_default);
        $this->assertFalse($second->fresh()->is_default);
    }

    public function test_client_can_edit_and_delete_addresses_keeping_a_default(): void
    {
        $user = User::factory()->create();

        $component = Livewire::actingAs($user)->test(AddressBook::class);

        $this->fillAddress($component->call('openCreate'), ['label' => 'Casa'])->call('save')->assertHasNoErrors();
        $this->fillAddress($component->call('openCreate'), ['label' => 'Oficina', 'addressLine' => 'Torre Norte'])->call('save')->assertHasNoErrors();

        $first = CustomerAddress::query()->where('label', 'Casa')->firstOrFail();
        $second = CustomerAddress::query()->where('label', 'Oficina')->firstOrFail();

        $this->assertTrue($first->is_default);
        $this->assertFalse($second->is_default);

        $component->call('openEdit', $first->id)
            ->assertSet('editingId', $first->id)
            ->assertSet('label', 'Casa')
            ->assertSet('estadoId', '24')
            ->set('label', 'Casa actualizada')
            ->set('addressLine', 'Av. Principal, local 2')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('statusMessage', 'Dirección actualizada correctamente.');

        $this->assertSame('Casa actualizada', $first->fresh()->label);
        $this->assertSame('Av. Principal, local 2', $first->fresh()->address_line);

        $component->call('delete', $first->id)
            ->assertSet('statusMessage', 'Dirección eliminada correctamente.');

        $this->assertDatabaseMissing('customer_addresses', ['id' => $first->id]);
        $this->assertTrue($second->fresh()->is_default);

        $component->call('delete', $second->id);

        $this->assertSame(0, CustomerAddress::query()->count());
    }

    public function test_address_validation_rejects_invalid_geography_and_empty_fields(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(AddressBook::class)
            ->call('openCreate')
            ->set('estadoId', '24')
            ->set('municipioId', '77')
            ->set('parroquiaId', '1117')
            ->set('ciudadId', '149')
            ->set('addressLine', '')
            ->call('save')
            ->assertHasErrors(['municipioId', 'parroquiaId', 'addressLine']);

        $this->assertDatabaseCount('customer_addresses', 0);
    }

    public function test_client_only_sees_and_manages_their_own_addresses(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $addressB = CustomerAddress::query()->create([
            'user_id' => $userB->id,
            'label' => 'Dirección de B',
            'estado_id' => 24,
            'municipio_id' => 462,
            'parroquia_id' => 1117,
            'ciudad_id' => 149,
            'address_line' => 'Calle de B, casa 9',
            'is_default' => true,
        ]);

        Livewire::actingAs($userA)
            ->test(AddressBook::class)
            ->assertDontSee('Calle de B, casa 9');

        Livewire::actingAs($userA)
            ->test(AddressBook::class)
            ->call('openEdit', $addressB->id)
            ->assertStatus(404);
    }

    public function test_another_user_cannot_delete_a_foreign_address(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $addressB = CustomerAddress::query()->create([
            'user_id' => $userB->id,
            'estado_id' => 24,
            'municipio_id' => 462,
            'address_line' => 'Calle de B, casa 9',
            'is_default' => true,
        ]);

        Livewire::actingAs($userA)
            ->test(AddressBook::class)
            ->call('delete', $addressB->id)
            ->assertStatus(404);

        $this->assertDatabaseHas('customer_addresses', ['id' => $addressB->id]);
    }

    public function test_profile_page_renders_the_address_book(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Direcciones de entrega')
            ->assertSee('Agregar dirección');
    }
}
