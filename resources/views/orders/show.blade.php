@extends('layouts.app')

@section('title', 'Pedido ' . $order->order_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h1 class="h4 mb-0">Pedido #{{ $order->order_number }}</h1>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Cliente:</strong> {{ $order->user->name }}</p>
                        <p class="mb-1"><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-1"><strong>Método de pago:</strong> {{ ucfirst($order->payment_method) }}</p>
                        <p class="mb-1"><strong>Estado:</strong>
                            <span class="badge text-bg-success">{{ $order->status }}</span>
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Dirección de envío:</strong></p>
                        <p class="mb-1 text-secondary">{{ $order->shipping_address ?: 'No especificada' }}</p>
                    </div>
                </div>

                <h2 class="h6 text-secondary">Artículos</h2>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Precio</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">${{ number_format($item->price, 2) }}</td>
                                    <td class="text-end">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end">Subtotal</td>
                                <td class="text-end">${{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Impuesto (15%)</td>
                                <td class="text-end">${{ number_format($order->tax, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Envío</td>
                                <td class="text-end">${{ number_format($order->shipping, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total</td>
                                <td class="text-end fw-bold">${{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <a href="{{ route('orders.index') }}" class="btn btn-outline-dark">Volver a mis pedidos</a>
            </div>
        </div>
    </div>
</div>
@endsection
