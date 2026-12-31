<?php

namespace Tests\Feature;

use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_account_summary_and_recent_orders(): void
    {
        $user = User::factory()->create();

        CustomerAddress::query()->create([
            'user_id' => $user->id,
            'label' => 'Casa',
            'estado_id' => 24,
            'municipio_id' => 462,
            'address_line' => 'Av. Principal, local 1',
            'is_default' => true,
        ]);

        $order = Order::query()->create([
            'number' => Order::generateNumber(),
            'user_id' => $user->id,
            'status' => Order::STATUS_PAID,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone_prefix' => '0414',
            'customer_phone_number' => '7654321',
            'delivery_type' => Order::DELIVERY_PICKUP,
            'subtotal_usd' => 10,
            'total_usd' => 10,
            'exchange_rate' => 950,
            'total_bs' => 9500,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Hola, '.$user->name);
        $response->assertSee('Mis pedidos');
        $response->assertSee('Direcciones de entrega');
        $response->assertSee('Pedidos recientes');
        $response->assertSee($order->number);
        $response->assertSee('$10.00');
        $response->assertSee(route('account.orders.index'), false);
        $response->assertSee(route('profile.show').'#direcciones', false);
    }

    public function test_dashboard_shows_empty_state_and_admin_link_for_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Aún no tienes pedidos')
            ->assertDontSee('Tienes acceso al panel administrativo');

        $this->flushSession();

        $admin = User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tienes acceso al panel administrativo')
            ->assertSee(route('admin.dashboard'), false);
    }
}
