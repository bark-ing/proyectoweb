<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Encryption\Encrypter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function recentlyViewedIds(TestResponse $response): array
    {
        $cookie = collect($response->headers->getCookies())
            ->first(fn ($c) => $c->getName() === 'ultimos_productos_vistos');

        $this->assertNotNull($cookie, 'La cookie ultimos_productos_vistos debe enviarse.');

        $plain = $this->app->make(Encrypter::class)->decrypt($cookie->getValue(), false);

        return json_decode(CookieValuePrefix::remove($plain), true);
    }

    public function test_product_listing_shows_products(): void
    {
        $product = Product::factory()->create();

        $this->get(route('products.index'))
            ->assertStatus(200)
            ->assertSee($product->name);
    }

    public function test_product_listing_filters_by_search_and_category(): void
    {
        $categoryA = Category::factory()->create();
        $categoryB = Category::factory()->create();

        $match = Product::factory()->create([
            'category_id' => $categoryA->id,
            'name' => 'Vestido Elegante',
        ]);
        $other = Product::factory()->create([
            'category_id' => $categoryB->id,
            'name' => 'Camisa Casual',
        ]);

        $this->get(route('products.index', ['search' => 'Vestido', 'category_id' => $categoryA->id]))
            ->assertStatus(200)
            ->assertSee($match->name)
            ->assertDontSee($other->name);
    }

    public function test_product_listing_filters_by_price_range(): void
    {
        $cheap = Product::factory()->create(['price' => 10.00]);
        $expensive = Product::factory()->create(['price' => 200.00]);

        $this->get(route('products.index', ['min_price' => 50, 'max_price' => 250]))
            ->assertStatus(200)
            ->assertSee($expensive->name)
            ->assertDontSee($cheap->name);
    }

    public function test_inactive_products_are_not_listed(): void
    {
        $inactive = Product::factory()->create(['is_active' => false]);

        $this->get(route('products.index'))
            ->assertDontSee($inactive->name);
    }

    public function test_product_detail_stores_cookie_of_recently_viewed_products(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route('products.show', $product->id));
        $response->assertStatus(200);
        $response->assertCookie('ultimos_productos_vistos');

        $this->assertEquals([$product->id], $this->recentlyViewedIds($response));
    }

    public function test_recently_viewed_cookie_keeps_last_five_products(): void
    {
        $products = Product::factory()->count(6)->create();

        $expected = [];

        foreach ($products as $product) {
            $response = $this->withCookie('ultimos_productos_vistos', json_encode($expected))
                ->get(route('products.show', $product->id));

            array_unshift($expected, $product->id);
            $expected = array_slice($expected, 0, 5);

            $this->assertEquals($expected, $this->recentlyViewedIds($response));
        }

        $this->assertCount(5, $expected);
        $this->assertEquals($products[5]->id, $expected[0]);
    }

    public function test_product_detail_returns_404_for_missing_product(): void
    {
        $this->get(route('products.show', 9999))->assertNotFound();
    }
}
