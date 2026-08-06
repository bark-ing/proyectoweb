@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h1 class="h3 mb-4">Finalizar compra</h1>

<div class="row g-4">
    <div class="col-lg-7">
        <form method="POST" action="{{ route('checkout.place') }}">
            @csrf

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h2 class="h6 mb-0"><i class="bi bi-truck me-1"></i> Dirección de envío</h2>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="shipping_address" class="form-label">Dirección completa</label>
                        <textarea id="shipping_address" name="shipping_address" rows="2"
                            class="form-control @error('shipping_address') is-invalid @enderror"
                            maxlength="255" required>{{ old('shipping_address', $user->address) }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h2 class="h6 mb-0"><i class="bi bi-credit-card me-1"></i> Método de pago</h2>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="pm_card" value="card"
                            checked @checked(old('payment_method', 'card') === 'card')>
                        <label class="form-check-label fw-semibold" for="pm_card">
                            <i class="bi bi-credit-card me-1"></i> Tarjeta de crédito / débito
                        </label>
                    </div>

                    <div class="card bg-light border-0 p-3 mb-3" id="cardFields">
                        <div class="mb-3">
                            <label for="card_number" class="form-label small">Número de tarjeta</label>
                            <input type="text" name="card_number" id="card_number"
                                class="form-control @error('card') is-invalid @enderror"
                                placeholder="1234 5678 9012 3456" value="{{ old('card_number') }}">
                            @error('card')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label for="card_expiry" class="form-label small">Expiración (MM/AA)</label>
                                <input type="text" name="card_expiry" id="card_expiry"
                                    class="form-control" placeholder="MM/AA" value="{{ old('card_expiry') }}">
                            </div>
                            <div class="col-6">
                                <label for="card_cvv" class="form-label small">CVV</label>
                                <input type="text" name="card_cvv" id="card_cvv" maxlength="4"
                                    class="form-control" placeholder="123" value="{{ old('card_cvv') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="pm_paypal" value="paypal"
                            @checked(old('payment_method') === 'paypal')>
                        <label class="form-check-label fw-semibold" for="pm_paypal">
                            <i class="bi bi-paypal me-1"></i> PayPal
                        </label>
                    </div>

                    <div class="small text-secondary mt-3">
                        <i class="bi bi-shield-lock me-1"></i>
                        Pasarela de pago simulada para fines educativos. No se procesan pagos reales.
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-dark btn-lg w-100">
                <i class="bi bi-lock-fill me-1"></i> Confirmar pago
            </button>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm sticky-lg-top" style="top: 80px;">
            <div class="card-header bg-dark text-white">
                <h2 class="h6 mb-0">Resumen del pedido</h2>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-3">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($totals['products'] as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td class="text-center">{{ $product->quantity }}</td>
                                    <td class="text-end">${{ number_format($product->price * $product->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Subtotal</span>
                    <span>${{ number_format($totals['subtotal'], 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Impuesto (15%)</span>
                    <span>${{ number_format($totals['tax'], 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Envío</span>
                    <span>
                        @if ($totals['shipping'] == 0)
                            <span class="text-success">Gratis</span>
                        @else
                            ${{ number_format($totals['shipping'], 2) }}
                        @endif
                    </span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fs-5">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold price">${{ number_format($totals['total'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
