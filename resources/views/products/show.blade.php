@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="row g-5">
    <div class="col-md-6">
        <img src="{{ asset($product->image ?? 'images/products/placeholder.svg') }}"
            class="img-fluid rounded-4 shadow-sm w-100" alt="{{ $product->name }}">
    </div>

    <div class="col-md-6">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <h1 class="h2 mb-2">{{ $product->name }}</h1>
        <p class="price fs-4 mb-3">${{ number_format($product->price, 2) }}</p>

        <p class="text-secondary">{{ $product->description }}</p>

        <div class="mb-3">
            @if ($product->stock > 0)
                <span class="badge text-bg-success">Disponible ({{ $product->stock }} en stock)</span>
            @else
                <span class="badge text-bg-danger">Agotado</span>
            @endif
        </div>

        @if ($product->stock > 0)
            <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2 align-items-center mb-3">
                @csrf
                <label for="quantity" class="form-label mb-0 fw-semibold">Cantidad</label>
                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}"
                    class="form-control" style="width: 90px;">
                <button type="submit" class="btn btn-dark flex-grow-1">
                    <i class="bi bi-cart-plus me-1"></i> Agregar al carrito
                </button>
            </form>
        @endif

        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Volver al catálogo
        </a>
    </div>
</div>

@if ($recomendados->isNotEmpty())
    <section class="mt-5">
        <h2 class="h4 mb-3">También te puede interesar</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
            @foreach ($recomendados as $recomendado)
                <div class="col">
                    <x-product-card :product="$recomendado" />
                </div>
            @endforeach
        </div>
    </section>
@endif

@include('partials.recently-viewed')
@endsection
