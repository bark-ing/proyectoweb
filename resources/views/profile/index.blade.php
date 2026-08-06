@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="h5 mb-0">Mis datos personales</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre completo</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                            name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Teléfono</label>
                        <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror"
                            name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Dirección</label>
                        <textarea id="address" class="form-control @error('address') is-invalid @enderror"
                            name="address" rows="2" maxlength="255">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Guardar cambios</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header bg-dark text-white">
                <h2 class="h5 mb-0">Cambiar contraseña</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Contraseña actual</label>
                        <input id="current_password" type="password"
                            class="form-control @error('current_password') is-invalid @enderror"
                            name="current_password" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Nueva contraseña</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmar nueva contraseña</label>
                        <input id="password_confirmation" type="password" class="form-control"
                            name="password_confirmation" required>
                    </div>

                    <button type="submit" class="btn btn-outline-dark w-100">Actualizar contraseña</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="h5 mb-0">Historial de pedidos</h2>
            </div>
            <div class="card-body">
                @forelse ($orders as $order)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between flex-wrap">
                            <div>
                                <strong>Pedido #{{ $order->order_number }}</strong>
                                <span class="badge text-bg-success ms-2">{{ $order->status }}</span>
                            </div>
                            <span class="text-secondary small">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="mb-1 mt-2 small">
                            @foreach ($order->items as $item)
                                {{ $item->quantity }} x {{ $item->product_name }}
                                @if (!$loop->last)
                                    ,
                                @endif
                            @endforeach
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-secondary small">
                                Pago: {{ $order->payment_method }} | Total:
                                <strong>${{ number_format($order->total, 2) }}</strong>
                            </span>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-dark">Ver detalle</a>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-secondary py-4">
                        <p class="mb-0">Aún no tienes pedidos.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-dark mt-3">Explorar productos</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
