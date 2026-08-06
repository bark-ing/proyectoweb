<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_cart(): void
    {
        $this->get(route('cart.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_add_product_to_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 10]);

        $response = $this->actingAs($user)
            ->post(route('cart.add', $product), ['quantity' => 2]);

        $response->assertRedirect(route('cart.index'));
        $this->assertSame(2, $this->app->make(\App\Services\CartService::class)->count());
    }

    public function test_user_can_update_and_remove_cart_items(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 10]);
        $cartService = $this->app->make(\App\Services\CartService::class);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2]);

        $this->actingAs($user)->put(route('cart.update', $product), ['quantity' => 5]);
        $this->assertSame(5, $cartService->count());

        $this->actingAs($user)->delete(route('cart.remove', $product));
        $this->assertSame(0, $cartService->count());
    }

    public function test_cart_total_includes_tax_and_shipping(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 40.00, 'stock' => 10]);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 1]);

        $cartService = $this->app->make(\App\Services\CartService::class);
        $totals = $cartService->totals();

        $this->assertEquals(40.00, $totals['subtotal']);
        $this->assertEquals(6.00, $totals['tax']);
        $this->assertEquals(5.00, $totals['shipping']);
        $this->assertEquals(51.00, $totals['total']);
    }

    public function test_shipping_is_free_over_one_hundred(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 60.00, 'stock' => 10]);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2]);

        $cartService = $this->app->make(\App\Services\CartService::class);
        $totals = $cartService->totals();

        $this->assertEquals(120.00, $totals['subtotal']);
        $this->assertEquals(0.00, $totals['shipping']);
    }

    public function test_cart_rejects_quantity_over_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 5]);

        $cartService = $this->app->make(\App\Services\CartService::class);
        $this->assertSame(0, $cartService->count());
    }
}
