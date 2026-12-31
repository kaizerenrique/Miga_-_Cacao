<?php

namespace Tests\Feature;

use App\Livewire\Cart\CheckoutForm;
use App\Models\Category;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CheckoutAddressTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = []): Product
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'categoria-checkout-direcciones'],
            ['name' => 'Categoría de prueba', 'is_active' => true],
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Harina de trigo',
            'price' => 2.50,
            'type' => Product::TYPE_INSUMO,
            'unit' => '1 kg',
            'stock' => 10,
            'is_active' => true,
        ], $attributes));
    }

    private function paymentMethod(): PaymentMethod
    {
        return PaymentMethod::query()->create([
            'type' => PaymentMethod::TYPE_PAGO_MOVIL,
            'label' => 'Pago Móvil principal',
            'config' => [
                'bank_code' => '0102',
                'phone_prefix' => '0414',
                'phone_number' => '7654321',
                'document_type' => 'cedula',
                'document_number' => 'V12345678',
                'holder_name' => 'María Pérez',
            ],
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    private function addressFor(User $user, array $attributes = []): CustomerAddress
    {
        return CustomerAddress::query()->create(array_merge([
            'user_id' => $user->id,
            'label' => 'Casa',
            'estado_id' => 24,
            'municipio_id' => 462,
            'parroquia_id' => 1117,
            'ciudad_id' => 149,
            'address_line' => 'Av. Principal, local 1',
            'address_reference' => 'Frente a la plaza',
            'is_default' => true,
        ], $attributes));
    }

    private function fillCheckout($component, PaymentMethod $method, array $overrides = [])
    {
        return $component
            ->set('customerName', $overrides['customerName'] ?? 'Ana Pérez')
            ->set('customerEmail', $overrides['customerEmail'] ?? 'ana@example.com')
            ->set('phonePrefix', $overrides['phonePrefix'] ?? '0414')
            ->set('phoneNumber', $overrides['phoneNumber'] ?? '7654321')
            ->set('paymentMethodId', (string) $method->id)
            ->set('paymentReference', $overrides['paymentReference'] ?? 'REF-123456');
    }

    public function test_checkout_uses_the_selected_saved_address(): void
    {
        $user = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $address = $this->addressFor($user);

        app(Cart::class)->add($product, 1);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);

        $component->assertSet('selectedAddressId', (string) $address->id);

        $this->fillCheckout($component, $method)
            ->set('deliveryType', Order::DELIVERY_COORDINATED)
            ->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::query()->firstOrFail();

        $this->assertSame(Order::DELIVERY_COORDINATED, $order->delivery_type);
        $this->assertSame(
            'Av. Principal, local 1, Altagracia, Libertador, Caracas, Distrito Capital',
            $order->delivery_address,
        );
        $this->assertSame('Frente a la plaza', $order->delivery_reference);
    }

    public function test_checkout_falls_back_to_a_manual_address_when_requested(): void
    {
        $user = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $this->addressFor($user);

        app(Cart::class)->add($product, 1);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);

        $this->fillCheckout($component, $method)
            ->set('deliveryType', Order::DELIVERY_COORDINATED)
            ->set('selectedAddressId', '')
            ->set('deliveryAddress', 'Calle Nueva, casa 5')
            ->set('deliveryReference', 'Al lado del abasto')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::query()->firstOrFail();

        $this->assertSame('Calle Nueva, casa 5', $order->delivery_address);
        $this->assertSame('Al lado del abasto', $order->delivery_reference);
    }

    public function test_checkout_requires_a_manual_address_when_saved_address_is_not_selected(): void
    {
        $user = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $this->addressFor($user);

        app(Cart::class)->add($product, 1);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);

        $this->fillCheckout($component, $method)
            ->set('deliveryType', Order::DELIVERY_COORDINATED)
            ->set('selectedAddressId', '')
            ->set('deliveryAddress', '')
            ->call('placeOrder')
            ->assertHasErrors('deliveryAddress');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_rejects_an_address_belonging_to_another_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $foreignAddress = $this->addressFor($otherUser, ['address_line' => 'Calle de otra persona']);

        app(Cart::class)->add($product, 1);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);

        $this->fillCheckout($component, $method)
            ->set('deliveryType', Order::DELIVERY_COORDINATED)
            ->set('selectedAddressId', (string) $foreignAddress->id)
            ->call('placeOrder')
            ->assertHasErrors('selectedAddressId');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_works_without_saved_addresses_using_manual_entry(): void
    {
        $user = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();

        app(Cart::class)->add($product, 1);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);

        $component->assertSet('selectedAddressId', '');

        $this->fillCheckout($component, $method)
            ->set('deliveryType', Order::DELIVERY_COORDINATED)
            ->set('deliveryAddress', 'Calle Manual, casa 7')
            ->set('deliveryReference', 'Portón negro')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::query()->firstOrFail();

        $this->assertSame('Calle Manual, casa 7', $order->delivery_address);
        $this->assertSame('Portón negro', $order->delivery_reference);
    }
}
