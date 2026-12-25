<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->where('email', 'admin@migaycacao.com')->firstOrFail();
    }

    public function test_admin_can_view_category_pages(): void
    {
        $admin = $this->admin();
        $category = Category::create(['name' => 'Chocolates']);

        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertOk();
    }

    public function test_admin_can_create_a_category_with_image(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())->post(route('admin.categories.store'), [
            'name' => 'Chocolates premium',
            'description' => 'Coberturas y tabletas.',
            'is_active' => 1,
            'sort_order' => 2,
            'image' => UploadedFile::fake()->image('chocolate.jpg'),
        ]);

        $response->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'Chocolates premium')->firstOrFail();

        $this->assertSame('chocolates-premium', $category->slug);
        $this->assertTrue($category->is_active);
        $this->assertSame(2, $category->sort_order);
        $this->assertNotNull($category->image);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_admin_can_update_a_category(): void
    {
        $category = Category::create(['name' => 'Insumos', 'is_active' => true]);

        $response = $this->actingAs($this->admin())->put(route('admin.categories.update', $category), [
            'name' => 'Insumos de repostería',
            'description' => 'Nueva descripción',
            'is_active' => 0,
            'sort_order' => 5,
        ]);

        $response->assertRedirect(route('admin.categories.index'));

        $category->refresh();

        $this->assertSame('Insumos de repostería', $category->name);
        $this->assertFalse($category->is_active);
        $this->assertSame(5, $category->sort_order);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'Postres']);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Torta',
            'price' => 20,
        ]);

        $response = $this->actingAs($this->admin())->delete(route('admin.categories.destroy', $category));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = Category::create(['name' => 'Temporal']);

        $response = $this->actingAs($this->admin())->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_user_without_permission_cannot_manage_categories(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.categories.store'), ['name' => 'X'])->assertForbidden();
        $this->assertTrue($user->fresh()->hasRole(AdminPermissions::ROLE_CUSTOMER) === false);
    }
}
