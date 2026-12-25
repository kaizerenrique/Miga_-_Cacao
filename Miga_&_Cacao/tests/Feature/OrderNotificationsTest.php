<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Notifications\OrderPaymentReviewedNotification;
use App\Notifications\OrderPlacedNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Services\Cart;
use App\Services\OrderCheckout;
use App\Services\OrderManager;
use App\Support\AdminPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    private function product(array $attributes = []): Product
    {
        $category = Category::query()->firstOrCreate(
            ['slug' => 'categoria-notificaciones'],
            ['name' => 'Categoría de notificaciones', 'is_active' => true],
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
            'instructions' => 'Enviar comprobante por WhatsApp.',
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    private function orderWithPayment(
        User $user,
        Product $product,
        PaymentMethod $method,
        array $orderAttributes = [],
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

        $order->items()->create([
            'product_id' => $product->id,
            'name' => $product->name,
            'type' => $product->type,
            'unit' => $product->unit,
            'price_usd' => 2.50,
            'quantity' => 2,
            'subtotal_usd' => 5,
        ]);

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

    public function test_placing_an_order_notifies_customer_and_admin(): void
    {
        Notification::fake();
        config()->set('orders.notifications.admin_email', 'pedidos@migaycacao.com');

        $user = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();

        app(Cart::class)->add($product, 2);

        $order = app(OrderCheckout::class)->place($user, [
            'customer_name' => 'Ana Pérez',
            'customer_email' => 'cliente@example.com',
            'phone_prefix' => '0414',
            'phone_number' => '7654321',
            'delivery_type' => Order::DELIVERY_PICKUP,
            'payment_method_id' => $method->id,
            'payment_reference' => 'REF-CLIENTE',
        ]);

        Notification::assertSentOnDemand(
            OrderPlacedNotification::class,
            function ($notification, $channels, $notifiable) use ($order) {
                if ($notifiable->routes['mail'] !== 'cliente@example.com') {
                    return false;
                }

                $rendered = $notification->toMail($notifiable)->render();

                return str_contains($rendered, $order->number)
                    && str_contains($rendered, 'Harina de trigo')
                    && str_contains($rendered, 'REF-CLIENTE')
                    && str_contains($rendered, 'Ver mi pedido');
            },
        );

        Notification::assertSentOnDemand(
            NewOrderNotification::class,
            function ($notification, $channels, $notifiable) use ($order) {
                if ($notifiable->routes['mail'] !== 'pedidos@migaycacao.com') {
                    return false;
                }

                $rendered = $notification->toMail($notifiable)->render();

                return str_contains($rendered, $order->number)
                    && str_contains($rendered, 'Ana Pérez')
                    && str_contains($rendered, 'Gestionar pedido');
            },
        );
    }

    public function test_admin_new_order_email_is_skipped_when_it_matches_the_customer_email(): void
    {
        Notification::fake();
        config()->set('orders.notifications.admin_email', 'cliente@example.com');

        $user = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();

        app(Cart::class)->add($product, 1);

        app(OrderCheckout::class)->place($user, [
            'customer_name' => 'Ana Pérez',
            'customer_email' => 'cliente@example.com',
            'phone_prefix' => '0414',
            'phone_number' => '7654321',
            'delivery_type' => Order::DELIVERY_PICKUP,
            'payment_method_id' => $method->id,
            'payment_reference' => 'REF-1',
        ]);

        Notification::assertSentOnDemandTimes(OrderPlacedNotification::class, 1);
        Notification::assertSentOnDemandTimes(NewOrderNotification::class, 0);
    }

    public function test_status_update_notifies_customer_only_when_status_changes(): void
    {
        Notification::fake();

        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);
        $manager = app(OrderManager::class);

        $manager->updateStatus($order, Order::STATUS_PREPARING, 'Preparando el pedido.');

        Notification::assertSentOnDemand(
            OrderStatusUpdatedNotification::class,
            function ($notification, $channels, $notifiable) {
                if ($notifiable->routes['mail'] !== 'ana@example.com') {
                    return false;
                }

                $rendered = $notification->toMail($notifiable)->render();

                return str_contains($rendered, 'En preparación')
                    && str_contains($rendered, 'Pago en revisión')
                    && str_contains($rendered, 'Ver mi pedido');
            },
        );

        $manager->updateStatus($order->fresh(), Order::STATUS_PREPARING, 'Mismo estado.');

        Notification::assertSentOnDemandTimes(OrderStatusUpdatedNotification::class, 1);
    }

    public function test_cancelling_an_order_sends_a_cancellation_status_notification(): void
    {
        Notification::fake();

        $customer = User::factory()->create();
        $product = $this->product(['stock' => 8]);
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);

        app(OrderManager::class)->updateStatus($order, Order::STATUS_CANCELLED);

        Notification::assertSentOnDemand(
            OrderStatusUpdatedNotification::class,
            function ($notification, $channels, $notifiable) {
                $rendered = $notification->toMail($notifiable)->render();

                return $notifiable->routes['mail'] === 'ana@example.com'
                    && str_contains($rendered, 'Cancelado')
                    && str_contains($rendered, 'El pedido fue cancelado');
            },
        );

        Notification::assertSentOnDemandTimes(OrderPaymentReviewedNotification::class, 0);
    }

    public function test_payment_approval_notifies_customer_without_duplicated_status_email(): void
    {
        Notification::fake();

        $customer = User::factory()->create();
        $admin = $this->admin();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);
        $payment = $order->payments()->firstOrFail();

        app(OrderManager::class)->approvePayment($order, $payment, $admin, 'Referencia verificada.');

        Notification::assertSentOnDemand(
            OrderPaymentReviewedNotification::class,
            function ($notification, $channels, $notifiable) {
                $rendered = $notification->toMail($notifiable)->render();

                return $notifiable->routes['mail'] === 'ana@example.com'
                    && str_contains($rendered, 'Tu pago fue confirmado')
                    && str_contains($rendered, 'Pagado')
                    && ! str_contains($rendered, 'no pudo ser verificado');
            },
        );

        Notification::assertSentOnDemandTimes(OrderStatusUpdatedNotification::class, 0);
    }

    public function test_payment_rejection_notifies_customer_with_reason(): void
    {
        Notification::fake();

        $customer = User::factory()->create();
        $admin = $this->admin();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);
        $payment = $order->payments()->firstOrFail();

        app(OrderManager::class)->rejectPayment($order, $payment, $admin, 'La referencia no coincide.');

        Notification::assertSentOnDemand(
            OrderPaymentReviewedNotification::class,
            function ($notification, $channels, $notifiable) {
                $rendered = $notification->toMail($notifiable)->render();

                return $notifiable->routes['mail'] === 'ana@example.com'
                    && str_contains($rendered, 'La referencia no coincide.')
                    && str_contains($rendered, 'Rechazado');
            },
        );

        Notification::assertSentOnDemandTimes(OrderStatusUpdatedNotification::class, 0);
    }

    public function test_notifications_are_not_sent_to_the_wrong_recipient(): void
    {
        Notification::fake();

        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method);

        app(OrderManager::class)->updateStatus($order, Order::STATUS_PREPARING);

        Notification::assertSentOnDemandTimes(OrderStatusUpdatedNotification::class, 1);

        Notification::assertSentOnDemand(
            OrderStatusUpdatedNotification::class,
            fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'ana@example.com',
        );
    }

    public function test_payment_proof_is_private_and_only_owner_or_staff_can_download_it(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payment-proofs/comprobante.pdf', 'contenido-privado');

        $customer = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method, [], [
            'proof_path' => 'payment-proofs/comprobante.pdf',
        ]);
        $payment = $order->payments()->firstOrFail();

        $ownerResponse = $this->actingAs($customer)->get(route('orders.payments.proof', [$order, $payment]));

        $ownerResponse->assertOk();
        $this->assertStringContainsString('inline', (string) $ownerResponse->headers->get('content-disposition'));

        $downloadResponse = $this->actingAs($customer)->get(route('orders.payments.proof', [
            'order' => $order,
            'payment' => $payment,
            'download' => 1,
        ]));

        $downloadResponse->assertOk();
        $this->assertStringContainsString('attachment', (string) $downloadResponse->headers->get('content-disposition'));
        $this->assertStringContainsString('comprobante-'.$order->number.'.pdf', (string) $downloadResponse->headers->get('content-disposition'));

        $this->flushSession();

        $adminResponse = $this->actingAs($this->admin())->get(route('orders.payments.proof', [$order, $payment]));
        $adminResponse->assertOk();

        $this->flushSession();

        $this->actingAs($otherUser)
            ->get(route('orders.payments.proof', [$order, $payment]))
            ->assertForbidden();
    }

    public function test_payment_proof_route_rejects_payment_from_another_order(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payment-proofs/otro.pdf', 'contenido');

        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();

        $orderA = $this->orderWithPayment($customer, $product, $method);
        $orderB = $this->orderWithPayment($customer, $product, $method, [], [
            'proof_path' => 'payment-proofs/otro.pdf',
        ]);
        $paymentB = $orderB->payments()->firstOrFail();

        $this->actingAs($customer)
            ->get(route('orders.payments.proof', [$orderA, $paymentB]))
            ->assertNotFound();
    }

    public function test_guest_is_redirected_from_payment_proof_route(): void
    {
        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method, [], [
            'proof_path' => 'payment-proofs/comprobante.pdf',
        ]);
        $payment = $order->payments()->firstOrFail();

        $this->get(route('orders.payments.proof', [$order, $payment]))
            ->assertRedirect(route('login'));
    }

    public function test_payment_proof_missing_file_returns_not_found(): void
    {
        Storage::fake('local');

        $customer = User::factory()->create();
        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method, [], [
            'proof_path' => 'payment-proofs/no-existe.pdf',
        ]);
        $payment = $order->payments()->firstOrFail();

        $this->actingAs($customer)
            ->get(route('orders.payments.proof', [$order, $payment]))
            ->assertNotFound();
    }

    public function test_seller_with_orders_view_permission_can_access_payment_proof(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payment-proofs/comprobante.pdf', 'contenido');

        $customer = User::factory()->create();
        $seller = User::factory()->create();
        $seller->assignRole(Role::findOrCreate(AdminPermissions::ROLE_SELLER, AdminPermissions::GUARD));

        $product = $this->product();
        $method = $this->paymentMethod();
        $order = $this->orderWithPayment($customer, $product, $method, [], [
            'proof_path' => 'payment-proofs/comprobante.pdf',
        ]);
        $payment = $order->payments()->firstOrFail();

        $this->actingAs($seller)
            ->get(route('orders.payments.proof', [$order, $payment]))
            ->assertOk();
    }
}
