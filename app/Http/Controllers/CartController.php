<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService,
    ) {
    }

    public function index()
    {
        $totals = $this->cartService->totals();

        return view('cart.index', compact('totals'));
    }

    public function add(Request $request, Product $product)
    {
        $quantity = $request->integer('quantity', 1);

        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'Este producto no está disponible.');
        }

        $this->cartService->add($product, $quantity);

        return redirect()->route('cart.index')
            ->with('success', "\"{$product->name}\" agregado al carrito.");
    }

    public function update(Request $request, Product $product)
    {
        $this->cartService->update($product, $request->integer('quantity', 1));

        return redirect()->route('cart.index')->with('success', 'Carrito actualizado.');
    }

    public function remove(Product $product)
    {
        $this->cartService->remove($product);

        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito.');
    }

    public function clear()
    {
        $this->cartService->clear();

        return redirect()->route('cart.index')->with('success', 'Carrito vaciado.');
    }
}
