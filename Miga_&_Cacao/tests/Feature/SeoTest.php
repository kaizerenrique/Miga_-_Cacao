<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_public_pages_and_active_products(): void
    {
        $category = Category::create(['name' => 'Postres', 'slug' => 'postres', 'is_active' => true]);
        $hiddenCategory = Category::create(['name' => 'Oculta', 'slug' => 'oculta', 'is_active' => false]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Torta visible',
            'price' => 12,
            'stock' => 3,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Torta oculta',
            'price' => 10,
            'is_active' => false,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringStartsWith('application/xml', (string) $response->headers->get('content-type'));

        $content = $response->getContent();

        $this->assertStringContainsString('<urlset', $content);
        $this->assertStringContainsString(route('home'), $content);
        $this->assertStringContainsString(route('catalog.index'), $content);
        $this->assertStringContainsString(route('catalog.index', ['category' => $category->slug]), $content);
        $this->assertStringContainsString(route('products.show', ['product' => 'torta-visible']), $content);
        $this->assertStringNotContainsString('torta-oculta', $content);
        $this->assertStringNotContainsString('oculta', $content);
    }

    public function test_robots_txt_blocks_private_sections_and_points_to_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $this->assertStringStartsWith('text/plain', (string) $response->headers->get('content-type'));

        $content = $response->getContent();

        $this->assertStringContainsString('User-agent: *', $content);
        $this->assertStringContainsString('Disallow: /admin', $content);
        $this->assertStringContainsString('Disallow: /checkout', $content);
        $this->assertStringContainsString('Disallow: /mis-pedidos', $content);
        $this->assertStringContainsString('Sitemap: '.route('sitemap'), $content);
    }

    public function test_product_detail_includes_seo_metadata_and_json_ld(): void
    {
        $category = Category::create(['name' => 'Chocolates', 'slug' => 'chocolates', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Chocolate de cobertura',
            'short_description' => 'Cobertura ideal para baños y rellenos.',
            'price' => 6.50,
            'stock' => 4,
            'is_active' => true,
        ]);

        $response = $this->get(route('products.show', $product));

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('products.show', $product).'">', false);
        $response->assertSee('<meta name="description" content="Cobertura ideal para baños y rellenos.">', false);
        $response->assertSee('<meta property="og:type" content="product">', false);
        $response->assertSee('<meta property="og:image" content="'.$product->image_url.'">', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"Product"', false);
        $response->assertSee('"price":"6.50"', false);
    }

    public function test_landing_includes_local_business_structured_data(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('home').'">', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"Bakery"', false);
        $response->assertSee('"@type":"WebSite"', false);
    }

    public function test_private_pages_are_not_indexed(): void
    {
        $response = $this->get(route('cart.index'));

        $response->assertOk();
        $response->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('account.orders.index'))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_public_pages_are_indexable(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<meta name="robots" content="index, follow">', false);
    }
}
