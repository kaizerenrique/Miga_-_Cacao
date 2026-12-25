<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientOrdersTest extends TestCase
{
    use RefreshDatabase;

    private function orderFor(User $user, array $attributes = []): Order
    {
        $order = Order::query()->create(array_merge([
            'number' => Order::generateNumber(),
            'user_id' => $user->id,
            'status' => Order::STATUS_PAYMENT_REVIEW,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone_prefix' => '0414',
            'customer_phone_number' => '7654321',
            'delivery_type' => Order::DELIVERY_PICKUP,
            'subtotal_usd' => 12,
            'total_usd' => 12,
            'exchange_rate' => 950,
            'total_bs' => 11400,
        ], $attributes));

        $method = PaymentMethod::query()->create([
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

        $order->payments()->create([
            'payment_method_id' => $method->id,
            'type' => $method->type,
            'label' => $method->label,
            'status' => OrderPayment::STATUS_IN_REVIEW,
            'reference' => 'REF-777',
            'amount_usd' => 12,
            'amount_bs' => 11400,
            'details' => $method->publicConfig(),
        ]);

        return $order;
    }

    public function test_guest_is_redirected_to_login_from_orders_history(): void
    {
        $this->get(route('account.orders.index'))->assertRedirect(route('login'));
    }

    public function test_client_sees_only_their_own_orders(): void
    {
        $ana = User::factory()->create();
        $luis = User::factory()->create();

        $anaOrder = $this->orderFor($ana);
        $luisOrder = $this->orderFor($luis);

        $response = $this->actingAs($ana)->get(route('account.orders.index'));

        $response->assertOk();
        $response->assertSee('Mis pedidos');
        $response->assertSee($anaOrder->number);
        $response->assertDontSee($luisOrder->number);
        $response->assertSee(route('orders.confirmation', ['order' => $anaOrder]), false);
    }

    public function test_client_without_orders_sees_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('account.orders.index'))
            ->assertOk()
            ->assertSee('Aún no tienes pedidos');
    }

    public function test_client_dashboard_navigation_links_to_orders_history(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Mis pedidos')
            ->assertSee(route('account.orders.index'), false);
    }
}
