<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Services\BcvExchangeRate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BcvExchangeRateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('bcv.enabled', true);
    }

    public function test_rate_is_fetched_from_bcv_and_cached(): void
    {
        Http::fake([
            '*' => Http::response('<div class="field-item">USD 949,2226</div>', 200),
        ]);

        $service = app(BcvExchangeRate::class);

        $this->assertSame(949.2226, $service->current());
        $this->assertSame(949.2226, $service->current());

        Http::assertSentCount(1);
    }

    public function test_rate_returns_null_when_bcv_is_unavailable(): void
    {
        Http::fake([
            '*' => Http::response('Error', 500),
        ]);

        $service = app(BcvExchangeRate::class);

        $this->assertNull($service->current());
        $this->assertNull($service->convertToBolivars(10));
    }

    public function test_service_falls_back_to_last_known_rate_when_bcv_fails(): void
    {
        Cache::put('bcv.usd.rate.last', 500.0, 600);

        Http::fake([
            '*' => Http::response('Error', 500),
        ]);

        $service = app(BcvExchangeRate::class);

        $this->assertSame(500.0, $service->current());
        $this->assertSame(500.0, $service->current());

        Http::assertSentCount(1);
    }

    public function test_product_formats_bolivars_price(): void
    {
        $product = new Product(['price' => '12.00']);

        $this->assertSame('$12.00', $product->formattedPrice());
        $this->assertSame('Bs. 11.390,67', $product->formattedBolivarsPrice(949.2226));
        $this->assertNull($product->formattedBolivarsPrice(null));
    }

    public function test_landing_displays_usd_and_bolivars_prices(): void
    {
        Http::fake([
            '*' => Http::response('<div>USD 949,2226</div>', 200),
        ]);

        $category = Category::create(['name' => 'Postres', 'is_active' => true]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Torta de cacao',
            'price' => 12,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('$12.00');
        $response->assertSee('Bs. 11.390,67');
        $response->assertSee('Bs. 949,22 por USD');
    }
}
