@extends('layouts.app')

@section('title', 'Pedido confirmado')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <i class="bi bi-check-circle-fill text-success display-1"></i>
                <h1 class="h3 mt-3">¡Gracias por tu compra!</h1>
                <p class="text-secondary">Tu pedido ha sido confirmado y está siendo procesado.</p>

                <div class="border rounded-3 bg-light p-4 my-4 text-start">
                    <div class="d-flex justify-content-between flex-wrap mb-2">
                        <span class="text-secondary">Número de pedido (seguimiento):</span>
                        <strong class="text-uppercase">{{ $order->order_number }}</strong>
                    </div>
                    <div class="d-flex justify-content-between flex-wrap mb-2">
                        <span class="text-secondary">Fecha:</span>
                        <strong>{{ $order->created_at->format('d/m/Y H:i') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between flex-wrap mb-2">
                        <span class="text-secondary">Método de pago:</span>
                        <strong>{{ ucfirst($order->payment_method) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between flex-wrap mb-2">
                        <span class="text-secondary">Estado:</span>
                        <strong><span class="badge text-bg-success">{{ $order->status }}</span></strong>
                    </div>
                    <div class="d-flex justify-content-between flex-wrap">
                        <span class="text-secondary">Total pagado:</span>
                        <strong class="price">${{ number_format($order->total, 2) }}</strong>
                    </div>
                </div>

                <h2 class="h5 mb-3">Detalle de la compra</h2>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-dark">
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

                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-dark">Ver mi pedido</a>
                    <a href="{{ route('products.index') }}" class="btn btn-dark">Seguir comprando</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
