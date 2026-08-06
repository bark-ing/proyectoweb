<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    protected function addToCart(): Product
    {
        $product = Product::factory()->create(['price' => 50.00, 'stock' => 10]);

        $this->actingAs($this->user)->post(route('cart.add', $product), ['quantity' => 2]);

        return $product;
    }

    public function test_guest_cannot_access_checkout(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_checkout_requires_a_non_empty_cart(): void
    {
        $this->actingAs($this->user)
            ->get(route('checkout.index'))
            ->assertRedirect(route('cart.index'));
    }

    public function test_card_payment_creates_order_with_tracking_number(): void
    {
        $product = $this->addToCart();

        $response = $this->actingAs($this->user)->post(route('checkout.place'), [
            'shipping_address' => 'Calle de prueba 123',
            'payment_method' => 'card',
            'card_number' => '4242 4242 4242 4242',
            'card_expiry' => date('m/y', strtotime('+1 year')),
            'card_cvv' => '123',
        ]);

        $order = Order::first();

        $this->assertNotNull($order);
        $response->assertRedirect(route('checkout.confirm', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $this->user->id,
            'payment_method' => 'card',
            'status' => 'confirmado',
            'total' => 115.00,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->assertStringStartsWith('VX-', $order->order_number);

        $cartService = $this->app->make(CartService::class);
        $this->assertSame(0, $cartService->count());
    }

    public function test_card_payment_rejects_invalid_card_number(): void
    {
        $this->addToCart();

        $response = $this->actingAs($this->user)->post(route('checkout.place'), [
            'shipping_address' => 'Calle de prueba 123',
            'payment_method' => 'card',
            'card_number' => '1234 5678 9012 3456',
            'card_expiry' => date('m/y', strtotime('+1 year')),
            'card_cvv' => '123',
        ]);

        $response->assertSessionHasErrors('card');
        $this->assertNull(Order::first());
    }

    public function test_paypal_payment_creates_order(): void
    {
        $this->addToCart();

        $response = $this->actingAs($this->user)->post(route('checkout.place'), [
            'shipping_address' => 'Calle de prueba 123',
            'payment_method' => 'paypal',
        ]);

        $this->assertNotNull(Order::first());
        $response->assertRedirect();
    }

    public function test_checkout_decrements_product_stock(): void
    {
        $product = $this->addToCart();

        $this->actingAs($this->user)->post(route('checkout.place'), [
            'shipping_address' => 'Calle de prueba 123',
            'payment_method' => 'paypal',
        ]);

        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_user_cannot_view_someone_elses_order(): void
    {
        $otherUser = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($this->user)
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }
}
