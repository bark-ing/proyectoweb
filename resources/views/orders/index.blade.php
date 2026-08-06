@extends('layouts.app')

@section('title', 'Mis pedidos')

@section('content')
<h1 class="h3 mb-4">Mis pedidos</h1>

@forelse ($orders as $order)
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <strong>Pedido #{{ $order->order_number }}</strong>
                <span class="badge text-bg-success ms-2">{{ $order->status }}</span>
            </div>
            <span class="text-secondary">{{ $order->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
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
                </table>
            </div>
            <div class="text-end mt-2">
                <span class="text-secondary me-3">Total: <strong>${{ number_format($order->total, 2) }}</strong></span>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-dark">Ver detalle</a>
            </div>
        </div>
    </div>
@empty
    <div class="text-center text-secondary py-5">
        <p>Aún no has realizado pedidos.</p>
        <a href="{{ route('products.index') }}" class="btn btn-dark">Explorar productos</a>
    </div>
@endforelse
@endsection
