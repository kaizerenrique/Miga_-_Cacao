<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    private function seller(): User
    {
        $user = User::factory()->create();

        $user->assignRole(Role::findOrCreate(
            AdminPermissions::ROLE_SELLER,
            AdminPermissions::GUARD,
        ));

        return $user;
    }

    private function product(array $attributes = []): Product
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'categoria-pedidos'],
            ['name' => 'Categoría de pedidos', 'is_active' => true],
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Harina de trigo',
            'price' => 2.50,
            'type' => Product::TYPE_INSUMO,
            'unit' => '1 kg',
            'stock' => 8,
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

    private function orderWithPayment(
        User $user,
        Product $product,
        PaymentMethod $method,
        array $orderAttributes = [],
        array $itemAttributes = [],
        array $paymentAttributes = [],
    ): Order {
        $order = Order::query()->create(array_merge([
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
            'exchange_rate' => 950,
            'total_bs' => 4750,
        ], $orderAttributes));

        $order->items()->create(array_merge([
            'product_id' => $product->id,
            'name' => $product->name,
            'type' => $product->type,
            'unit' => $product->unit,
            'price_usd' => 2.50,
            'quantity' => 2,
            'subtotal_usd' => 5,
        ], $itemAttributes));

        $order->payments()->create(array_merge([
            'payment_method_id' => $method->id,
            'type' => $method->type,
            'label' => $method->label,
            'status' => OrderPayment::STATUS_IN_REVIEW,
            'reference' => 'REF-123',
            'amount_usd' => 5,
            'amount_bs' => 4750,
            'details' => $method->publicConfig(),
        ], $paymentAttributes));

        return $order->fresh();
    }

    public function test_admin_can_view_orders_list_and_detail(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);

        $this->actingAs($this->admin())
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('Ana Pérez');

        $this->actingAs($this->admin())
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('Harina de trigo')
            ->assertSee('REF-123')
            ->assertSee('Pago Móvil principal');
    }

    public function test_orders_can_be_filtered_by_status_search_payment_type_and_date(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();
        $pagoMovil = $this->paymentMethod();
        $transfer = $this->paymentMethod([
            'type' => PaymentMethod::TYPE_TRANSFER,
            'label' => 'Transferencia Banesco',
            'config' => [
                'bank_code' => '0134',
                'account_number' => '01340000123456789012',
                'document_type' => 'rif',
                'document_number' => 'J123456789',
                'holder_name' => 'Miga & Cacao C.A.',
            ],
        ]);

        $recent = $this->orderWithPayment($customer, $product, $pagoMovil, [
            'status' => Order::STATUS_PAYMENT_REVIEW,
            'customer_name' => 'Ana Pérez',
        ]);

        $old = $this->orderWithPayment($customer, $product, $transfer, [
            'status' => Order::STATUS_PAID,
            'customer_name' => 'Luis Gómez',
            'customer_email' => 'luis@example.com',
        ]);

        $old->forceFill(['created_at' => now()->subDays(3)])->save();

        $this->actingAs($this->admin())
            ->get(route('admin.orders.index', ['status' => Order::STATUS_PAID]))
            ->assertOk()
            ->assertSee($old->number)
            ->assertDontSee($recent->number);

        $this->actingAs($this->admin())
            ->get(route('admin.orders.index', ['search' => 'Ana']))
            ->assertOk()
            ->assertSee($recent->number)
            ->assertDontSee($old->number);

        $this->actingAs($this->admin())
            ->get(route('admin.orders.index', ['payment_type' => PaymentMethod::TYPE_TRANSFER]))
            ->assertOk()
            ->assertSee($old->number)
            ->assertDontSee($recent->number);

        $this->actingAs($this->admin())
            ->get(route('admin.orders.index', [
                'from' => now()->subDays(5)->format('Y-m-d'),
                'to' => now()->subDays(2)->format('Y-m-d'),
            ]))
            ->assertOk()
            ->assertSee($old->number)
            ->assertDontSee($recent->number);
    }

    public function test_user_without_permission_cannot_access_admin_orders(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);

        $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.orders.show', $order))->assertForbidden();
        $this->actingAs($customer)
            ->put(route('admin.orders.status.update', $order), ['status' => Order::STATUS_PAID])
            ->assertForbidden();
    }

    public function test_seller_can_update_order_status_but_cannot_verify_payments(): void
    {
        $customer = User::factory()->create();
        $seller = $this->seller();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);
        $payment = $order->payments()->firstOrFail();

        $this->actingAs($seller)->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($seller)->get(route('admin.orders.show', $order))->assertOk();

        $this->actingAs($seller)
            ->put(route('admin.orders.status.update', $order), [
                'status' => Order::STATUS_PREPARING,
                'admin_notes' => 'Preparando pedido',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::STATUS_PREPARING, $order->fresh()->status);

        $this->actingAs($seller)
            ->put(route('admin.orders.payments.approve', [$order, $payment]))
            ->assertForbidden();

        $this->actingAs($seller)
            ->put(route('admin.orders.payments.reject', [$order, $payment]))
            ->assertForbidden();

        $this->assertSame(OrderPayment::STATUS_IN_REVIEW, $payment->fresh()->status);
    }

    public function test_admin_can_update_order_status_and_internal_notes(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);

        $this->actingAs($this->admin())
            ->put(route('admin.orders.status.update', $order), [
                'status' => Order::STATUS_PREPARING,
                'admin_notes' => 'Cliente retira mañana.',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();

        $this->assertSame(Order::STATUS_PREPARING, $order->status);
        $this->assertSame('Cliente retira mañana.', $order->admin_notes);
    }

    public function test_cancelling_order_restores_stock_once_and_cannot_be_reversed(): void
    {
        $customer = User::factory()->create();
        $product = $this->product(['stock' => 8]);
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);
        $payment = $order->payments()->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.orders.status.update', $order), [
                'status' => Order::STATUS_CANCELLED,
                'admin_notes' => 'Cliente desistió.',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();

        $this->assertSame(Order::STATUS_CANCELLED, $order->status);
        $this->assertNotNull($order->cancelled_at);
        $this->assertNotNull($order->stock_restored_at);
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(OrderPayment::STATUS_REJECTED, $payment->fresh()->status);
        $this->assertSame('Pedido cancelado.', $payment->fresh()->review_notes);

        $this->actingAs($this->admin())
            ->put(route('admin.orders.status.update', $order), [
                'status' => Order::STATUS_CANCELLED,
                'admin_notes' => 'Nota actualizada.',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame('Nota actualizada.', $order->fresh()->admin_notes);

        $this->actingAs($this->admin())
            ->put(route('admin.orders.status.update', $order), [
                'status' => Order::STATUS_PAID,
            ])
            ->assertSessionHas('error');

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
    }

    public function test_cancelling_made_to_order_does_not_change_stock(): void
    {
        $customer = User::factory()->create();
        $product = $this->product([
            'name' => 'Torta por encargo',
            'type' => Product::TYPE_POR_ENCARGO,
            'stock' => null,
        ]);
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);

        $this->actingAs($this->admin())
            ->put(route('admin.orders.status.update', $order), [
                'status' => Order::STATUS_CANCELLED,
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertNull($product->fresh()->stock);
        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
    }

    public function test_admin_can_approve_payment(): void
    {
        $customer = User::factory()->create();
        $admin = $this->admin();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);
        $payment = $order->payments()->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.orders.payments.approve', [$order, $payment]), [
                'review_notes' => 'Referencia verificada.',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $payment->refresh();

        $this->assertSame(OrderPayment::STATUS_APPROVED, $payment->status);
        $this->assertSame($admin->id, $payment->verified_by);
        $this->assertNotNull($payment->verified_at);
        $this->assertSame('Referencia verificada.', $payment->review_notes);
        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
    }

    public function test_admin_can_reject_and_then_approve_payment(): void
    {
        $customer = User::factory()->create();
        $admin = $this->admin();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);
        $payment = $order->payments()->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.orders.payments.reject', [$order, $payment]), [
                'review_notes' => 'La referencia no coincide.',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $payment->refresh();
        $this->assertSame(OrderPayment::STATUS_REJECTED, $payment->status);
        $this->assertSame('La referencia no coincide.', $payment->review_notes);
        $this->assertSame(Order::STATUS_PAYMENT_REJECTED, $order->fresh()->status);

        $this->actingAs($admin)
            ->put(route('admin.orders.payments.approve', [$order, $payment]), [
                'review_notes' => 'Verificado nuevamente.',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $payment->refresh();
        $this->assertSame(OrderPayment::STATUS_APPROVED, $payment->status);
        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
    }

    public function test_payment_must_belong_to_the_order_being_reviewed(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();

        $orderA = $this->orderWithPayment($customer, $product, $method);
        $orderB = $this->orderWithPayment($customer, $product, $method);
        $paymentB = $orderB->payments()->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.orders.payments.approve', [$orderA, $paymentB]))
            ->assertNotFound();

        $this->assertSame(OrderPayment::STATUS_IN_REVIEW, $paymentB->fresh()->status);
    }

    public function test_payment_of_cancelled_order_cannot_be_verified(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method, [
            'status' => Order::STATUS_CANCELLED,
        ]);
        $payment = $order->payments()->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.orders.payments.approve', [$order, $payment]), [
                'review_notes' => 'Intento',
            ])
            ->assertSessionHas('error');

        $this->assertSame(OrderPayment::STATUS_IN_REVIEW, $payment->fresh()->status);
        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
    }

    public function test_dashboard_shows_order_metrics_and_recent_orders(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();

        $paid = $this->orderWithPayment($customer, $product, $method, [
            'status' => Order::STATUS_PAID,
            'subtotal_usd' => 100,
            'total_usd' => 100,
        ]);

        $pending = $this->orderWithPayment($customer, $product, $method, [
            'status' => Order::STATUS_PAYMENT_REVIEW,
            'customer_name' => 'Cliente Pendiente',
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ventas del mes')
            ->assertSee('$100.00')
            ->assertSee('Pedidos recientes')
            ->assertSee($paid->number)
            ->assertSee($pending->number);
    }
}
