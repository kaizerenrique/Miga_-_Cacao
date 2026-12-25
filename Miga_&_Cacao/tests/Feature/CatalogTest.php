<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function category(string $name, array $attributes = []): Category
    {
        return Category::create(array_merge(['name' => $name, 'is_active' => true], $attributes));
    }

    private function product(Category $category, array $attributes = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Producto de prueba',
            'price' => 10,
            'type' => Product::TYPE_INSUMO,
            'stock' => 5,
            'is_active' => true,
        ], $attributes));
    }

    public function test_catalog_lists_only_active_products(): void
    {
        $category = $this->category('Insumos');

        $this->product($category, ['name' => 'Harina de trigo', 'stock' => 12]);
        $this->product($category, ['name' => 'Producto oculto', 'is_active' => false]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee('Harina de trigo');
        $response->assertDontSee('Producto oculto');
    }

    public function test_catalog_can_filter_by_category_search_and_type(): void
    {
        $insumos = $this->category('Insumos');
        $postres = $this->category('Postres');

        $this->product($insumos, ['name' => 'Harina premium', 'type' => Product::TYPE_INSUMO, 'stock' => 8]);
        $this->product($postres, [
            'name' => 'Torta de chocolate',
            'type' => Product::TYPE_POR_ENCARGO,
            'stock' => null,
        ]);

        $this->get(route('catalog.index', ['category' => $insumos->slug]))
            ->assertOk()
            ->assertSee('Harina premium')
            ->assertDontSee('Torta de chocolate');

        $this->get(route('catalog.index', ['type' => Product::TYPE_POR_ENCARGO]))
            ->assertOk()
            ->assertSee('Torta de chocolate')
            ->assertDontSee('Harina premium');

        $this->get(route('catalog.index', ['search' => 'harina']))
            ->assertOk()
            ->assertSee('Harina premium')
            ->assertDontSee('Torta de chocolate');

        $this->get(route('catalog.index', ['category' => 'no-existe']))->assertNotFound();
    }

    public function test_catalog_shows_product_availability(): void
    {
        $category = $this->category('Insumos');

        $this->product($category, ['name' => 'Cacao en polvo', 'stock' => 7, 'unit' => '250 g']);
        $this->product($category, ['name' => 'Vainilla agotada', 'stock' => 0]);
        $this->product($category, [
            'name' => 'Torta personalizada',
            'type' => Product::TYPE_POR_ENCARGO,
            'stock' => null,
        ]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee('Disponible: 7 · 250 g');
        $response->assertSee('Agotado');
        $response->assertSee('Hecho por encargo');
    }

    public function test_product_detail_page_shows_product_information(): void
    {
        $category = $this->category('Chocolates');
        $product = $this->product($category, [
            'name' => 'Chocolate de cobertura',
            'short_description' => 'Ideal para baños y rellenos.',
            'description' => 'Cobertura semiamarga de excelente brillo.',
            'price' => 6.5,
            'stock' => 14,
            'unit' => '500 g',
        ]);

        $response = $this->get(route('products.show', $product));

        $response->assertOk();
        $response->assertSee('Chocolate de cobertura');
        $response->assertSee('Ideal para baños y rellenos.');
        $response->assertSee('Cobertura semiamarga de excelente brillo.');
        $response->assertSee('$6.50');
        $response->assertSee('Disponible: 14 · 500 g');
        $response->assertSee('Chocolates');
    }

    public function test_inactive_product_detail_returns_not_found(): void
    {
        $category = $this->category('Insumos');
        $product = $this->product($category, ['is_active' => false]);

        $this->get(route('products.show', $product))->assertNotFound();
    }

    public function test_product_detail_lists_related_products_from_same_category(): void
    {
        $category = $this->category('Insumos');
        $otherCategory = $this->category('Postres');

        $product = $this->product($category, ['name' => 'Harina']);
        $this->product($category, ['name' => 'Azúcar']);
        $this->product($otherCategory, ['name' => 'Torta']);

        $response = $this->get(route('products.show', $product));

        $response->assertOk();
        $response->assertSee('Azúcar');
        $response->assertSee('También te puede interesar');
    }

    public function test_landing_links_to_catalog_and_product_detail(): void
    {
        $category = $this->category('Postres');
        $product = $this->product($category, [
            'name' => 'Cupcakes',
            'type' => Product::TYPE_POR_ENCARGO,
            'stock' => null,
            'is_featured' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('catalog.index'), false);
        $response->assertSee(route('products.show', $product), false);
    }
}
