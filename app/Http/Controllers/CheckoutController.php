<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected PaymentService $paymentService,
    ) {
    }

    public function index()
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $totals = $this->cartService->totals();
        $user = auth()->user();

        return view('checkout.index', compact('totals', 'user'));
    }

    public function place(Request $request)
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $totals = $this->cartService->totals();

        $validated = $request->validate([
            'shipping_address' => 'required|string|max:255',
            'payment_method' => 'required|in:card,paypal',
            'card_number' => 'required_if:payment_method,card|nullable|string',
            'card_expiry' => 'required_if:payment_method,card|nullable|string',
            'card_cvv' => 'required_if:payment_method,card|nullable|string',
        ]);

        $cardValid = ['valid' => true];

        if ($request->payment_method === 'card') {
            $cardValid = $this->paymentService->validateCard(
                $validated['card_number'],
                $validated['card_expiry'],
                $validated['card_cvv'],
            );

            if (! $cardValid['valid']) {
                return back()->withErrors(['card' => $cardValid['message']])->withInput();
            }
        }

        $payment = $this->paymentService->charge($request->payment_method, $totals['total'], $cardValid);

        if (! $payment['success']) {
            return back()->with('error', 'No se pudo procesar el pago. Intenta de nuevo.');
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => $this->generateOrderNumber(),
            'subtotal' => $totals['subtotal'],
            'tax' => $totals['tax'],
            'shipping' => $totals['shipping'],
            'total' => $totals['total'],
            'payment_method' => $request->payment_method,
            'payment_status' => 'paid',
            'status' => 'confirmado',
            'shipping_address' => $validated['shipping_address'],
        ]);

        foreach ($totals['products'] as $product) {
            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'quantity' => $product->quantity,
            ]);

            $product->decrement('stock', $product->quantity);
        }

        $this->cartService->clear();

        return redirect()->route('checkout.confirm', $order)
            ->with('success', '¡Pago procesado exitosamente! Tu pedido fue confirmado.');
    }

    public function confirm(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load('items', 'user');

        return view('checkout.confirm', compact('order'));
    }

    protected function generateOrderNumber(): string
    {
        return 'VX-' . date('ymdHis') . '-' . strtoupper(Str::random(4));
    }
}
