<?php

namespace Tests\Unit;

use App\Services\CartService;
use PHPUnit\Framework\TestCase;

class CartServiceTest extends TestCase
{
    private function service(): CartService
    {
        return new CartService();
    }

    public function test_tax_is_15_percent_of_subtotal(): void
    {
        $service = $this->service();
        $this->assertEquals(15.0, $service->tax(100.00));
        $this->assertEquals(7.5, $service->tax(50.00));
        $this->assertEquals(0.0, $service->tax(0.00));
    }

    public function test_shipping_is_free_over_the_minimum(): void
    {
        $service = $this->service();
        $this->assertEquals(0.0, $service->shipping(100.00));
        $this->assertEquals(0.0, $service->shipping(150.00));
        $this->assertEquals(5.0, $service->shipping(99.99));
        $this->assertEquals(5.0, $service->shipping(0.00));
    }

    public function test_total_sums_subtotal_tax_and_shipping(): void
    {
        $service = $this->service();
        $this->assertEquals(120.0, $service->total(100.00, 15.00, 5.00));
        $this->assertEquals(115.0, $service->total(100.00, 15.00, 0.00));
        $this->assertEquals(0.0, $service->total(0.00, 0.00, 0.00));
    }

    public function test_total_is_rounded_to_two_decimals(): void
    {
        $service = $this->service();
        $this->assertEquals(119.97, $service->total(99.99, 14.9985, 4.9815));
    }
}
