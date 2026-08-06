<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => 'VX-' . strtoupper(Str::random(10)),
            'subtotal' => 100.00,
            'tax' => 15.00,
            'shipping' => 5.00,
            'total' => 120.00,
            'payment_method' => 'card',
            'payment_status' => 'paid',
            'status' => 'confirmado',
            'shipping_address' => 'Dirección de ejemplo 123',
        ];
    }
}
