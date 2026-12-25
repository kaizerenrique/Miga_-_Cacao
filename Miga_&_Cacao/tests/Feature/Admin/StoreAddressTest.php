<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\StoreAddressForm;
use App\Models\Setting;
use App\Models\User;
use App\Support\StoreAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StoreAddressTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    public function test_admin_can_view_store_address_settings_page(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.settings.edit'));

        $response->assertOk();
        $response->assertSee('Dirección de la tienda');
    }

    public function test_user_without_permission_cannot_view_store_address_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.settings.edit'))->assertForbidden();
    }

    public function test_store_address_can_be_saved_through_the_component(): void
    {
        Livewire::actingAs($this->admin())
            ->test(StoreAddressForm::class)
            ->set('estadoId', '24')
            ->set('municipioId', '462')
            ->set('parroquiaId', '1117')
            ->set('ciudadId', '149')
            ->set('addressLine', 'Av. Principal, local 1')
            ->set('addressReference', 'Frente a la plaza')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('saved', true);

        $summary = app(StoreAddress::class)->summary();

        $this->assertSame('Av. Principal, local 1, Altagracia, Libertador, Caracas, Distrito Capital', $summary['formatted']);
        $this->assertSame('Frente a la plaza', $summary['reference']);
        $this->assertSame('24', Setting::get(StoreAddress::KEY_ESTADO));
        $this->assertSame('462', Setting::get(StoreAddress::KEY_MUNICIPIO));
    }

    public function test_store_address_validation_rejects_invalid_geography(): void
    {
        Livewire::actingAs($this->admin())
            ->test(StoreAddressForm::class)
            ->set('estadoId', '24')
            ->set('municipioId', '77')
            ->set('parroquiaId', '1117')
            ->set('addressLine', '')
            ->call('save')
            ->assertHasErrors(['municipioId', 'parroquiaId', 'addressLine']);

        $this->assertNull(Setting::get(StoreAddress::KEY_ESTADO));
    }

    public function test_changing_state_resets_dependent_geography(): void
    {
        Livewire::actingAs($this->admin())
            ->test(StoreAddressForm::class)
            ->set('estadoId', '24')
            ->set('municipioId', '462')
            ->set('parroquiaId', '1117')
            ->set('ciudadId', '149')
            ->set('estadoId', '14')
            ->assertSet('municipioId', '')
            ->assertSet('parroquiaId', '')
            ->assertSet('ciudadId', '');
    }

    public function test_landing_displays_the_configured_store_address(): void
    {
        $address = app(StoreAddress::class);

        $address->save([
            'estado_id' => 24,
            'municipio_id' => 462,
            'parroquia_id' => 1117,
            'ciudad_id' => 149,
            'address_line' => 'Av. Principal, local 1',
            'address_reference' => 'Frente a la plaza',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Av. Principal, local 1, Altagracia, Libertador, Caracas, Distrito Capital');
        $response->assertSee('Frente a la plaza');
    }

    public function test_store_address_section_is_hidden_when_not_configured(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Dirección');
    }
}
