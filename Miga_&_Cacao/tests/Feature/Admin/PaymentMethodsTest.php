<?php

namespace Tests\Feature\Admin;

use App\Livewire\Admin\PaymentMethodsManager;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class PaymentMethodsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    public function test_admin_can_view_payment_methods_page(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Pasarelas de pago');
    }

    public function test_user_without_permission_cannot_view_payment_methods(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.payments.index'))->assertForbidden();
        $this->assertFalse($user->can('payments.view'));
    }

    public function test_admin_can_create_a_pago_movil_method(): void
    {
        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openCreate', 'pago_movil')
            ->assertSet('showModal', true)
            ->set('label', 'Pago Móvil principal')
            ->set('bankCode', '0102')
            ->set('documentType', 'cedula')
            ->set('documentNumber', 'v-12345678')
            ->set('holderName', 'María Pérez')
            ->set('phonePrefix', '0414')
            ->set('phoneNumber', '7654321')
            ->set('instructions', 'Enviar comprobante por WhatsApp')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false)
            ->assertSet('statusMessage', 'Método de pago agregado correctamente.');

        $method = PaymentMethod::query()->ofType(PaymentMethod::TYPE_PAGO_MOVIL)->firstOrFail();

        $this->assertSame('Pago Móvil principal', $method->label);
        $this->assertTrue($method->is_active);
        $this->assertSame([
            'bank_code' => '0102',
            'phone_prefix' => '0414',
            'phone_number' => '7654321',
            'document_type' => 'cedula',
            'document_number' => 'V12345678',
            'holder_name' => 'María Pérez',
        ], $method->config);
    }

    public function test_admin_can_create_a_transfer_method_with_document_and_holder(): void
    {
        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openCreate', 'transferencia')
            ->set('bankCode', '0102')
            ->set('documentType', 'rif')
            ->set('documentNumber', 'j-12345678-9')
            ->set('holderName', 'Miga & Cacao C.A.')
            ->set('accountNumber', '01020000123456789012')
            ->call('save')
            ->assertHasNoErrors();

        $method = PaymentMethod::query()->ofType(PaymentMethod::TYPE_TRANSFER)->firstOrFail();

        $this->assertSame('J123456789', $method->config['document_number']);
        $this->assertSame('Miga & Cacao C.A.', $method->config['holder_name']);
        $this->assertSame('01020000123456789012', $method->config['account_number']);
        $this->assertSame('Transferencia bancaria', $method->displayLabel());
    }

    public function test_payment_method_validation_rejects_invalid_data(): void
    {
        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openCreate', 'pago_movil')
            ->set('bankCode', 'XXXX')
            ->set('documentType', 'rif')
            ->set('documentNumber', '123')
            ->set('holderName', '')
            ->set('phonePrefix', '0411')
            ->set('phoneNumber', '12345')
            ->call('save')
            ->assertHasErrors([
                'bankCode',
                'documentNumber',
                'holderName',
                'phonePrefix',
                'phoneNumber',
            ]);

        $this->assertDatabaseCount('payment_methods', 0);

        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openCreate', 'transferencia')
            ->set('bankCode', '0102')
            ->set('documentType', 'cedula')
            ->set('documentNumber', 'V12345678')
            ->set('holderName', 'Titular')
            ->set('accountNumber', '12345')
            ->call('save')
            ->assertHasErrors(['accountNumber']);
    }

    public function test_admin_can_edit_and_delete_a_payment_method(): void
    {
        $method = PaymentMethod::query()->create([
            'type' => PaymentMethod::TYPE_PAGO_MOVIL,
            'label' => 'Cuenta inicial',
            'config' => [
                'bank_code' => '0102',
                'phone_prefix' => '0412',
                'phone_number' => '1234567',
                'document_type' => 'cedula',
                'document_number' => 'V12345678',
                'holder_name' => 'Titular',
            ],
            'is_active' => true,
            'sort_order' => 0,
        ]);

        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openEdit', $method->id)
            ->assertSet('showModal', true)
            ->assertSet('bankCode', '0102')
            ->assertSet('phoneNumber', '1234567')
            ->set('label', 'Cuenta actualizada')
            ->set('phoneNumber', '7654321')
            ->set('isActive', false)
            ->set('sortOrder', '3')
            ->call('save')
            ->assertHasNoErrors();

        $method->refresh();

        $this->assertSame('Cuenta actualizada', $method->label);
        $this->assertSame('7654321', $method->config['phone_number']);
        $this->assertFalse($method->is_active);
        $this->assertSame(3, $method->sort_order);

        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('deleteMethod', $method->id)
            ->assertSet('statusMessage', 'Método de pago eliminado correctamente.');

        $this->assertDatabaseMissing('payment_methods', ['id' => $method->id]);
    }

    public function test_paypal_configuration_is_encrypted_and_secret_is_preserved_when_blank(): void
    {
        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openCreate', 'paypal')
            ->set('paypalEmail', 'pagos@migaycacao.com')
            ->set('paypalMode', 'live')
            ->set('paypalClientId', 'client-id-123')
            ->set('paypalClientSecret', 'super-secret-token')
            ->call('save')
            ->assertHasNoErrors();

        $method = PaymentMethod::query()->ofType(PaymentMethod::TYPE_PAYPAL)->firstOrFail();

        $this->assertSame('super-secret-token', $method->configValue('client_secret'));

        $rawConfig = DB::table('payment_methods')->where('id', $method->id)->value('config');

        $this->assertIsString($rawConfig);
        $this->assertStringNotContainsString('super-secret-token', $rawConfig);
        $this->assertStringNotContainsString('client-id-123', $rawConfig);

        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openEdit', $method->id)
            ->assertSet('paypalClientSecret', '')
            ->assertSet('hasPaypalClientSecret', true)
            ->set('paypalMode', 'sandbox')
            ->call('save')
            ->assertHasNoErrors();

        $method->refresh();

        $this->assertSame('super-secret-token', $method->configValue('client_secret'));
        $this->assertSame('sandbox', $method->configValue('mode'));

        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openEdit', $method->id)
            ->set('paypalClientSecret', 'new-secret-token')
            ->call('save')
            ->assertHasNoErrors();

        $method->refresh();

        $this->assertSame('new-secret-token', $method->configValue('client_secret'));
    }

    public function test_binance_configuration_can_be_created_and_secret_is_encrypted(): void
    {
        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openCreate', 'binance')
            ->set('binancePayId', '123456789')
            ->set('binanceRecipientName', 'Miga & Cacao')
            ->set('binanceApiKey', 'binance-key')
            ->set('binanceApiSecret', 'binance-secret')
            ->call('save')
            ->assertHasNoErrors();

        $method = PaymentMethod::query()->ofType(PaymentMethod::TYPE_BINANCE)->firstOrFail();

        $this->assertSame('123456789', $method->configValue('pay_id'));
        $this->assertSame('binance-secret', $method->configValue('api_secret'));

        $rawConfig = DB::table('payment_methods')->where('id', $method->id)->value('config');

        $this->assertIsString($rawConfig);
        $this->assertStringNotContainsString('binance-secret', $rawConfig);
    }

    public function test_single_configuration_method_opens_existing_record_for_editing(): void
    {
        $paypal = PaymentMethod::query()->create([
            'type' => PaymentMethod::TYPE_PAYPAL,
            'config' => [
                'email' => 'pagos@migaycacao.com',
                'client_id' => null,
                'client_secret' => null,
                'mode' => 'sandbox',
            ],
            'is_active' => true,
            'sort_order' => 0,
        ]);

        Livewire::actingAs($this->admin())
            ->test(PaymentMethodsManager::class)
            ->call('openCreate', 'paypal')
            ->assertSet('showModal', true)
            ->assertSet('editingId', $paypal->id)
            ->assertSet('paypalEmail', 'pagos@migaycacao.com');
    }
}
