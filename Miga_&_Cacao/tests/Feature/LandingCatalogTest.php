<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_shows_only_active_categories(): void
    {
        Category::create(['name' => 'Categoría visible', 'is_active' => true, 'sort_order' => 1]);
        Category::create(['name' => 'Categoría oculta', 'is_active' => false, 'sort_order' => 2]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Categoría visible');
        $response->assertDontSee('Categoría oculta');
    }

    public function test_landing_shows_only_active_featured_products_with_price(): void
    {
        $category = Category::create(['name' => 'Postres', 'is_active' => true]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Torta destacada',
            'short_description' => 'Deliciosa torta.',
            'price' => 15,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Producto no destacado',
            'price' => 10,
            'is_featured' => false,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Producto inactivo',
            'price' => 12,
            'is_featured' => true,
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Torta destacada');
        $response->assertSee('$15.00');
        $response->assertDontSee('Producto no destacado');
        $response->assertDontSee('Producto inactivo');
    }

    public function test_catalog_seeder_is_idempotent(): void
    {
        $this->seed(CatalogSeeder::class);
        $this->seed(CatalogSeeder::class);

        $this->assertSame(4, Category::count());
        $this->assertSame(7, Product::count());
        $this->assertSame(4, Product::where('is_featured', true)->count());
    }
}
