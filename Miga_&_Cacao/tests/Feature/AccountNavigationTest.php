<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_reach_login_and_register_from_the_public_menu(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Acceder');
        $response->assertSee('Iniciar sesión');
        $response->assertSee('Crear cuenta');
        $response->assertSee(route('login'), false);
        $response->assertSee(route('register'), false);

        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_guest_does_not_see_account_dashboard_links(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('Mi panel');
        $response->assertDontSee('Mis pedidos');
        $response->assertDontSee('Cerrar sesión');
    }

    public function test_authenticated_customer_sees_dashboard_and_orders_links(): void
    {
        $user = User::factory()->create(['name' => 'Ana Pérez']);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertSee('Mi panel');
        $response->assertSee('Mis pedidos');
        $response->assertSee('Mi perfil');
        $response->assertSee('Cerrar sesión');
        $response->assertSee(route('dashboard'), false);
        $response->assertSee(route('account.orders.index'), false);
        $response->assertSee(route('profile.show'), false);
        $response->assertDontSee(route('login'), false);
        $response->assertDontSee(route('register'), false);
    }

    public function test_admin_sees_admin_panel_link_in_account_menu(): void
    {
        $admin = User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Administración')
            ->assertSee(route('admin.dashboard'), false);
    }

    public function test_regular_customer_does_not_see_admin_panel_link(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('admin.dashboard'), false);
    }

    public function test_account_links_are_available_from_other_public_pages(): void
    {
        $user = User::factory()->create();

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);

        $this->actingAs($user)
            ->get(route('catalog.index'))
            ->assertOk()
            ->assertSee(route('dashboard'), false)
            ->assertSee(route('account.orders.index'), false);
    }
}
