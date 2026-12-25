<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    public function test_admin_can_view_product_pages(): void
    {
        $admin = $this->admin();
        $category = Category::create(['name' => 'Postres']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Brownie',
            'price' => 5,
        ]);

        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.edit', $product))->assertOk();
    }

    public function test_admin_can_create_a_product_with_image(): void
    {
        Storage::fake('public');
        $category = Category::create(['name' => 'Postres']);

        $response = $this->actingAs($this->admin())->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Torta de cacao',
            'short_description' => 'Bizcocho húmedo de cacao.',
            'description' => 'Descripción completa.',
            'price' => '18.50',
            'is_active' => 1,
            'is_featured' => 1,
            'sort_order' => 1,
            'image' => UploadedFile::fake()->image('torta.jpg'),
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('name', 'Torta de cacao')->firstOrFail();

        $this->assertSame('torta-de-cacao', $product->slug);
        $this->assertSame('18.50', $product->price);
        $this->assertTrue($product->is_featured);
        $this->assertTrue($product->is_active);
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_admin_can_update_a_product(): void
    {
        $category = Category::create(['name' => 'Postres']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Brownie',
            'price' => 5,
        ]);

        $response = $this->actingAs($this->admin())->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'name' => 'Brownie intenso',
            'short_description' => 'Actualizado',
            'price' => '7.25',
            'is_active' => 1,
            'is_featured' => 0,
            'sort_order' => 3,
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('Brownie intenso', $product->name);
        $this->assertSame('7.25', $product->price);
        $this->assertFalse($product->is_featured);
    }

    public function test_product_requires_a_valid_category_and_price(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.products.store'), [
            'category_id' => 999,
            'name' => 'Producto inválido',
            'price' => -5,
        ]);

        $response->assertSessionHasErrors(['category_id', 'price']);
        $this->assertDatabaseMissing('products', ['name' => 'Producto inválido']);
    }

    public function test_admin_can_delete_a_product(): void
    {
        $category = Category::create(['name' => 'Postres']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Temporal',
            'price' => 1,
        ]);

        $response = $this->actingAs($this->admin())->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_user_without_permission_cannot_manage_products(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.products.index'))->assertForbidden();
    }
}
