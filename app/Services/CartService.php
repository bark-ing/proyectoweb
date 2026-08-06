<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    public const TAX_RATE = 0.15;

    public const SHIPPING_FLAT = 5.00;

    public const FREE_SHIPPING_MIN = 100.00;

    protected string $key = 'cart';

    public function add(Product $product, int $quantity = 1): void
    {
        if ($quantity < 1 || $quantity > $product->stock) {
            return;
        }

        $cart = $this->all();
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $quantity, $product->stock);
        Session::put($this->key, $cart);
    }

    public function update(Product $product, int $quantity): void
    {
        if ($quantity < 1 || $quantity > $product->stock) {
            return;
        }

        $cart = $this->all();
        $cart[$product->id] = $quantity;
        Session::put($this->key, $cart);
    }

    public function remove(Product $product): void
    {
        $cart = $this->all();
        unset($cart[$product->id]);
        Session::put($this->key, $cart);
    }

    public function clear(): void
    {
        Session::forget($this->key);
    }

    public function all(): array
    {
        return Session::get($this->key, []);
    }

    public function count(): int
    {
        return array_sum($this->all());
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    public function products(): Collection
    {
        $cart = $this->all();

        if (empty($cart)) {
            return collect();
        }

        return Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->map(function (Product $product) use ($cart) {
                $product->quantity = $cart[$product->id];

                return $product;
            });
    }

    public function subtotal(Collection $products): float
    {
        return round($products->sum(fn (Product $product) => $product->price * $product->quantity), 2);
    }

    public function tax(float $subtotal): float
    {
        return round($subtotal * self::TAX_RATE, 2);
    }

    public function shipping(float $subtotal): float
    {
        return $subtotal >= self::FREE_SHIPPING_MIN ? 0.0 : self::SHIPPING_FLAT;
    }

    public function total(float $subtotal, float $tax, float $shipping): float
    {
        return round($subtotal + $tax + $shipping, 2);
    }

    public function totals(): array
    {
        $products = $this->products();
        $subtotal = $this->subtotal($products);
        $tax = $this->tax($subtotal);
        $shipping = $this->shipping($subtotal);

        return [
            'products' => $products,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $this->total($subtotal, $tax, $shipping),
        ];
    }
}
