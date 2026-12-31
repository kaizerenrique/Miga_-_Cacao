<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RepeatOrderTest extends TestCase
{
    use RefreshDatabase;

    private function category(): Category
    {
        return Category::query()->firstOrCreate(
            ['slug' => 'categoria-repetir'],
            ['name' => 'Categoría de repetir', 'is_active' => true],
        );
    }

    private function product(string $name, array $attributes = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $this->category()->id,
            'name' => $name,
            'price' => 2.50,
            'type' => Product::TYPE_INSUMO,
            'unit' => '1 kg',
            'stock' => 10,
            'is_active' => true,
        ], $attributes));
    }

    /**
     * @param  array<int, array{0: Product, 1: int}>  $items
     */
    private function order(User $user, array $items): Order
    {
        $order = Order::query()->create([
            'number' => Order::generateNumber(),
            'user_id' => $user->id,
            'status' => Order::STATUS_PAID,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone_prefix' => '0414',
            'customer_phone_number' => '7654321',
            'delivery_type' => Order::DELIVERY_PICKUP,
            'subtotal_usd' => 5,
            'total_usd' => 5,
            'exchange_rate' => 950,
            'total_bs' => 4750,
        ]);

        foreach ($items as [$product, $quantity]) {
            $order->items()->create([
                'product_id' => $product->id,
                'name' => $product->name,
                'type' => $product->type,
                'unit' => $product->unit,
                'price_usd' => $product->price,
                'quantity' => $quantity,
                'subtotal_usd' => (float) $product->price * $quantity,
            ]);
        }

        return $order->fresh();
    }

    public function test_owner_can_repeat_an_order_and_items_are_added_to_the_cart(): void
    {
        $user = User::factory()->create();
        $harina = $this->product('Harina de trigo', ['stock' => 5]);
        $chocolate = $this->product('Chocolate de cobertura', ['stock' => 10]);

        $order = $this->order($user, [[$harina, 2], [$chocolate, 1]]);

        $response = $this->actingAs($user)->post(route('account.orders.repeat', $order));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success', "Agregamos 2 productos del pedido {$order->number} al carrito.");

        $raw = app(Cart::class)->raw();

        $this->assertSame(2, $raw[$harina->id]);
        $this->assertSame(1, $raw[$chocolate->id]);
    }

    public function test_repeat_order_adjusts_quantities_and_reports_unavailable_products(): void
    {
        $user = User::factory()->create();
        $lowStock = $this->product('Harina con poco stock', ['stock' => 1]);
        $inactive = $this->product('Producto inactivo', ['is_active' => false, 'stock' => 5]);
        $soldOut = $this->product('Producto agotado', ['stock' => 0]);

        $order = $this->order($user, [[$lowStock, 3], [$inactive, 1], [$soldOut, 2]]);

        $response = $this->actingAs($user)->post(route('account.orders.repeat', $order));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');

        $message = session('success');

        $this->assertStringContainsString('Agregamos 1 producto', $message);
        $this->assertStringContainsString('Ajustamos cantidades por disponibilidad: Harina con poco stock.', $message);
        $this->assertStringContainsString('No están disponibles: Producto inactivo, Producto agotado.', $message);

        $raw = app(Cart::class)->raw();

        $this->assertSame(1, $raw[$lowStock->id]);
        $this->assertArrayNotHasKey($inactive->id, $raw);
        $this->assertArrayNotHasKey($soldOut->id, $raw);
    }

    public function test_repeat_order_respects_quantities_already_in_the_cart(): void
    {
        $user = User::factory()->create();
        $product = $this->product('Chispas de chocolate', ['stock' => 5]);
        $order = $this->order($user, [[$product, 2]]);

        app(Cart::class)->add($product, 4);

        $response = $this->actingAs($user)->post(route('account.orders.repeat', $order));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');

        $this->assertSame(5, app(Cart::class)->raw()[$product->id]);
        $this->assertStringContainsString('Ajustamos cantidades por disponibilidad: Chispas de chocolate.', session('success'));
    }

    public function test_repeat_order_returns_error_when_nothing_is_available(): void
    {
        $user = User::factory()->create();
        $product = $this->product('Producto agotado', ['stock' => 0]);
        $order = $this->order($user, [[$product, 1]]);

        $response = $this->actingAs($user)
            ->from(route('account.orders.index'))
            ->post(route('account.orders.repeat', $order));

        $response->assertRedirect(route('account.orders.index'));
        $response->assertSessionHas('error');

        $this->assertStringContainsString("No pudimos repetir el pedido {$order->number}.", session('error'));
        $this->assertTrue(app(Cart::class)->isEmpty());
    }

    public function test_repeat_order_allows_made_to_order_products(): void
    {
        $user = User::factory()->create();
        $cupcakes = $this->product('Cupcakes artesanales', [
            'type' => Product::TYPE_POR_ENCARGO,
            'stock' => null,
            'price' => 12,
            'unit' => '6 unidades',
        ]);
        $order = $this->order($user, [[$cupcakes, 2]]);

        $this->actingAs($user)->post(route('account.orders.repeat', $order))
            ->assertRedirect(route('cart.index'));

        $this->assertSame(2, app(Cart::class)->raw()[$cupcakes->id]);
    }

    public function test_another_user_cannot_repeat_someone_elses_order(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->product('Harina de trigo');
        $order = $this->order($owner, [[$product, 1]]);

        $this->actingAs($otherUser)
            ->post(route('account.orders.repeat', $order))
            ->assertNotFound();

        $this->assertTrue(app(Cart::class)->isEmpty());
    }

    public function test_guest_cannot_repeat_an_order(): void
    {
        $owner = User::factory()->create();
        $product = $this->product('Harina de trigo');
        $order = $this->order($owner, [[$product, 1]]);

        $this->post(route('account.orders.repeat', $order))
            ->assertRedirect(route('login'));
    }

    public function test_orders_history_shows_repeat_order_button(): void
    {
        $user = User::factory()->create();
        $product = $this->product('Harina de trigo');
        $order = $this->order($user, [[$product, 1]]);

        $this->actingAs($user)
            ->get(route('account.orders.index'))
            ->assertOk()
            ->assertSee('Repetir pedido')
            ->assertSee(route('account.orders.repeat', $order), false);
    }
}
