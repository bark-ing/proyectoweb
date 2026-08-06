@extends('layouts.app')

@section('title', 'Carrito de compras')

@section('content')
<h1 class="h3 mb-4">Carrito de compras</h1>

@if ($totals['products']->isEmpty())
    <div class="text-center text-secondary py-5">
        <i class="bi bi-cart-x display-4 d-block mb-3 text-secondary"></i>
        <p>Tu carrito está vacío.</p>
        <a href="{{ route('products.index') }}" class="btn btn-dark">Ir al catálogo</a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="table-responsive">
                <table class="table table-bordered align-middle bg-white shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th class="text-center" style="width: 140px;">Cantidad</th>
                            <th class="text-end">Precio</th>
                            <th class="text-end">Subtotal</th>
                            <th style="width: 60px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($totals['products'] as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ asset($product->image ?? 'images/products/placeholder.svg') }}"
                                            width="60" height="60" class="rounded" alt="{{ $product->name }}">
                                        <div>
                                            <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark fw-semibold">
                                                {{ $product->name }}
                                            </a>
                                            <div class="small text-secondary">{{ $product->category->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $product) }}" id="quantity-form-{{ $product->id }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $product->quantity }}"
                                            min="1" max="{{ $product->stock }}"
                                            class="form-control form-control-sm text-center quantity-input">
                                    </form>
                                </td>
                                <td class="text-end">${{ number_format($product->price, 2) }}</td>
                                <td class="text-end fw-semibold">${{ number_format($product->price * $product->quantity, 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.remove', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-x-circle me-1"></i> Vaciar carrito
                </button>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h2 class="h6 mb-0">Resumen de la compra</h2>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <strong>${{ number_format($totals['subtotal'], 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Impuesto (15%)</span>
                        <strong>${{ number_format($totals['tax'], 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Envío</span>
                        <strong>
                            @if ($totals['shipping'] == 0)
                                <span class="text-success">Gratis</span>
                            @else
                                ${{ number_format($totals['shipping'], 2) }}
                            @endif
                        </strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fs-5">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold price">${{ number_format($totals['total'], 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn btn-dark w-100">
                        <i class="bi bi-bag-check me-1"></i> Proceder al pago
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
