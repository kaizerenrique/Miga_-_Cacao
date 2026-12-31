<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_include_security_headers(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        $response->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_security_headers_are_present_on_catalog_and_auth_pages(): void
    {
        $category = Category::create(['name' => 'Postres', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Torta de cacao',
            'price' => 12,
            'stock' => 5,
            'is_active' => true,
        ]);

        foreach ([route('catalog.index'), route('products.show', $product), route('login')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        }
    }
}
