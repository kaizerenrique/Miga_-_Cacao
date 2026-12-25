<?php

namespace Tests\Feature;

use App\Livewire\Cart\CartPage;
use App\Livewire\Cart\CheckoutForm;
use App\Livewire\Cart\ProductPurchase;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use App\Services\BcvExchangeRate;
use App\Services\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = []): Product
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'categoria-prueba'],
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

    private function paymentMethod(array $attributes = []): PaymentMethod
    {
        return PaymentMethod::query()->create(array_merge([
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
            'instructions' => 'Enviar comprobante por WhatsApp.',
            'is_active' => true,
            'sort_order' => 1,
        ], $attributes));
    }

    private function fillCheckoutValidData($component, PaymentMethod $method, array $overrides = [])
    {
        return $component
            ->set('customerName', $overrides['customerName'] ?? 'Ana Pérez')
            ->set('customerEmail', $overrides['customerEmail'] ?? 'ana@example.com')
            ->set('phonePrefix', $overrides['phonePrefix'] ?? '0414')
            ->set('phoneNumber', $overrides['phoneNumber'] ?? '7654321')
            ->set('deliveryType', $overrides['deliveryType'] ?? Order::DELIVERY_PICKUP)
            ->set('deliveryAddress', $overrides['deliveryAddress'] ?? '')
            ->set('deliveryReference', $overrides['deliveryReference'] ?? '')
            ->set('customerNotes', $overrides['customerNotes'] ?? '')
            ->set('paymentMethodId', (string) $method->id)
            ->set('paymentReference', $overrides['paymentReference'] ?? 'REF-123456');
    }

    public function test_cart_service_adds_updates_and_removes_items(): void
    {
        $product = $this->product();
        $cart = app(Cart::class);

        $cart->add($product, 2);

        $this->assertSame(2, $cart->count());
        $this->assertSame(5.0, $cart->subtotalUsd());
        $this->assertSame(2, $cart->raw()[$product->id]);

        $cart->update($product->id, 4);

        $this->assertSame(4, $cart->count());
        $this->assertSame(10.0, $cart->subtotalUsd());

        $cart->remove($product->id);

        $this->assertTrue($cart->isEmpty());
        $this->assertSame(0, $cart->count());
    }

    public function test_cart_clamps_quantity_to_available_stock(): void
    {
        $product = $this->product(['stock' => 3]);
        $cart = app(Cart::class);

        $cart->add($product, 5);

        $this->assertSame(3, $cart->raw()[$product->id]);

        $cart->add($product, 2);

        $this->assertSame(3, $cart->raw()[$product->id]);
    }

    public function test_inactive_products_are_ignored_in_the_cart(): void
    {
        $product = $this->product();
        $cart = app(Cart::class);

        $cart->add($product, 2);
        $product->update(['is_active' => false]);

        $this->assertTrue($cart->isEmpty());
        $this->assertSame(0, $cart->count());
        $this->assertSame([], $cart->raw());
    }

    public function test_product_purchase_component_adds_items_to_the_cart(): void
    {
        $product = $this->product(['stock' => 5]);

        Livewire::test(ProductPurchase::class, ['product' => $product])
            ->set('quantity', 2)
            ->call('addToCart')
            ->assertHasNoErrors()
            ->assertSet('statusMessage', 'Producto agregado al carrito.');

        $this->assertSame(2, app(Cart::class)->raw()[$product->id]);
    }

    public function test_product_purchase_component_rejects_quantities_above_stock(): void
    {
        $product = $this->product(['stock' => 2]);

        Livewire::test(ProductPurchase::class, ['product' => $product])
            ->set('quantity', 3)
            ->call('addToCart')
            ->assertHasErrors('quantity');

        $this->assertTrue(app(Cart::class)->isEmpty());
    }

    public function test_cart_page_shows_items_and_updates_quantities(): void
    {
        $product = $this->product(['stock' => 5]);
        $cart = app(Cart::class);
        $cart->add($product, 2);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Harina de trigo')
            ->assertSee('$5.00')
            ->assertSee('Resumen del pedido');

        Livewire::test(CartPage::class)
            ->call('increment', $product->id)
            ->assertHasNoErrors();

        $this->assertSame(3, app(Cart::class)->raw()[$product->id]);

        Livewire::test(CartPage::class)
            ->set("quantities.{$product->id}", 10)
            ->call('syncQuantity', $product->id)
            ->assertHasErrors("quantities.{$product->id}");

        $this->assertSame(5, app(Cart::class)->raw()[$product->id]);

        Livewire::test(CartPage::class)
            ->call('remove', $product->id);

        $this->assertTrue(app(Cart::class)->isEmpty());
    }

    public function test_cart_page_shows_empty_state(): void
    {
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Tu carrito está vacío');
    }

    public function test_checkout_requires_authentication(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_checkout_redirects_to_cart_when_cart_is_empty(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('checkout.index'))
            ->assertRedirect(route('cart.index'));
    }

    public function test_authenticated_user_can_place_an_order_and_stock_is_reserved(): void
    {
        $this->mock(BcvExchangeRate::class, function ($mock) {
            $mock->shouldReceive('current')->andReturn(950.0);
        });

        $user = User::factory()->create();
        $product = $this->product(['stock' => 10, 'price' => 2.50]);
        $method = $this->paymentMethod();

        app(Cart::class)->add($product, 3);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);
        $this->fillCheckoutValidData($component, $method, [
            'deliveryType' => Order::DELIVERY_COORDINATED,
            'deliveryAddress' => 'Av. Principal, edificio 1',
            'deliveryReference' => 'Frente a la plaza',
            'customerNotes' => 'Entregar en la tarde',
        ])->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::query()->with(['items', 'payments'])->firstOrFail();

        $component->assertRedirect(route('orders.confirmation', ['order' => $order]));

        $this->assertStringStartsWith('MC-'.now()->format('Ymd').'-', $order->number);
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame(Order::STATUS_PAYMENT_REVIEW, $order->status);
        $this->assertSame('Ana Pérez', $order->customer_name);
        $this->assertSame('0414', $order->customer_phone_prefix);
        $this->assertSame('7654321', $order->customer_phone_number);
        $this->assertSame(Order::DELIVERY_COORDINATED, $order->delivery_type);
        $this->assertSame('Av. Principal, edificio 1', $order->delivery_address);
        $this->assertSame('7.50', $order->total_usd);
        $this->assertSame('7.50', $order->subtotal_usd);
        $this->assertSame('950.00', $order->exchange_rate);
        $this->assertSame('7125.00', $order->total_bs);

        $this->assertCount(1, $order->items);
        $item = $order->items->first();
        $this->assertSame($product->id, $item->product_id);
        $this->assertSame('Harina de trigo', $item->name);
        $this->assertSame(Product::TYPE_INSUMO, $item->type);
        $this->assertSame('1 kg', $item->unit);
        $this->assertSame('2.50', $item->price_usd);
        $this->assertSame(3, $item->quantity);
        $this->assertSame('7.50', $item->subtotal_usd);

        $payment = $order->payments->first();
        $this->assertSame($method->id, $payment->payment_method_id);
        $this->assertSame(PaymentMethod::TYPE_PAGO_MOVIL, $payment->type);
        $this->assertSame('Pago Móvil principal', $payment->label);
        $this->assertSame('en_revision', $payment->status);
        $this->assertSame('REF-123456', $payment->reference);
        $this->assertSame('0102', $payment->detail('bank_code'));
        $this->assertNull($payment->detail('client_secret'));

        $this->assertSame(7, $product->fresh()->stock);
        $this->assertTrue(app(Cart::class)->isEmpty());
    }

    public function test_made_to_order_products_do_not_reduce_stock(): void
    {
        $user = User::factory()->create();
        $product = $this->product([
            'name' => 'Torta por encargo',
            'type' => Product::TYPE_POR_ENCARGO,
            'stock' => null,
            'price' => 30,
            'unit' => '12 porciones',
        ]);
        $method = $this->paymentMethod();

        app(Cart::class)->add($product, 2);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);
        $this->fillCheckoutValidData($component, $method)->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::query()->with('items')->firstOrFail();

        $this->assertNull($product->fresh()->stock);
        $this->assertSame('60.00', $order->total_usd);
        $this->assertSame(Product::TYPE_POR_ENCARGO, $order->items->first()->type);
    }

    public function test_checkout_validates_required_fields_and_payment_reference(): void
    {
        $user = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();

        app(Cart::class)->add($product, 1);

        Livewire::actingAs($user)
            ->test(CheckoutForm::class)
            ->set('customerName', '')
            ->set('customerEmail', 'no-es-correo')
            ->set('phonePrefix', '0411')
            ->set('phoneNumber', '12345')
            ->set('deliveryType', Order::DELIVERY_COORDINATED)
            ->set('deliveryAddress', '')
            ->set('paymentMethodId', (string) $method->id)
            ->set('paymentReference', '')
            ->call('placeOrder')
            ->assertHasErrors([
                'customerName',
                'customerEmail',
                'phonePrefix',
                'phoneNumber',
                'deliveryAddress',
                'paymentReference',
            ]);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_blocks_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();
        $product = $this->product(['stock' => 5]);
        $method = $this->paymentMethod();

        app(Cart::class)->add($product, 5);
        $product->update(['stock' => 2]);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);
        $this->fillCheckoutValidData($component, $method)->call('placeOrder')
            ->assertHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertFalse(app(Cart::class)->isEmpty());
    }

    public function test_inactive_payment_method_cannot_be_used(): void
    {
        $user = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod(['is_active' => false]);

        app(Cart::class)->add($product, 1);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);
        $component
            ->set('customerName', 'Ana Pérez')
            ->set('customerEmail', 'ana@example.com')
            ->set('phonePrefix', '0414')
            ->set('phoneNumber', '7654321')
            ->set('paymentMethodId', (string) $method->id)
            ->set('paymentReference', 'REF-1')
            ->call('placeOrder')
            ->assertHasErrors('paymentMethodId');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_payment_proof_is_stored_and_confirmation_is_restricted_to_owner(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();

        app(Cart::class)->add($product, 1);

        $component = Livewire::actingAs($user)->test(CheckoutForm::class);
        $this->fillCheckoutValidData($component, $method, [
            'paymentReference' => 'REF-999',
        ])
            ->set('paymentProof', UploadedFile::fake()->create('comprobante.pdf', 120, 'application/pdf'))
            ->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::query()->firstOrFail();
        $payment = $order->payments()->firstOrFail();

        $this->assertNotNull($payment->proof_path);
        Storage::disk('public')->assertExists($payment->proof_path);

        $this->actingAs($user)
            ->get(route('orders.confirmation', ['order' => $order]))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('REF-999')
            ->assertSee('Pago registrado')
            ->assertSee('Ver comprobante enviado');

        $this->actingAs($otherUser)
            ->get(route('orders.confirmation', ['order' => $order]))
            ->assertNotFound();
    }

    public function test_guest_cannot_view_order_confirmation(): void
    {
        $user = User::factory()->create();

        $order = Order::query()->create([
            'number' => Order::generateNumber(),
            'user_id' => $user->id,
            'status' => Order::STATUS_PAYMENT_REVIEW,
            'customer_name' => 'Ana Pérez',
            'customer_email' => 'ana@example.com',
            'customer_phone_prefix' => '0414',
            'customer_phone_number' => '7654321',
            'delivery_type' => Order::DELIVERY_PICKUP,
            'subtotal_usd' => 5,
            'total_usd' => 5,
        ]);

        $this->get(route('orders.confirmation', ['order' => $order]))
            ->assertRedirect(route('login'));
    }
}
