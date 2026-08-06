@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<section class="hero-section rounded-4 p-5 mb-5 text-center">
    <h1 class="display-5 fw-bold">Vexia Deluxe</h1>
    <p class="lead mb-4">Descubre la nueva temporada de moda para toda la familia.</p>
    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Ver catálogo</a>
</section>

<section class="mb-5">
    <h2 class="h4 mb-3">Categorías</h2>
    <div class="row g-3">
        @foreach ($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('categories.show', $category) }}"
                    class="text-decoration-none">
                    <div class="card shadow-sm text-center h-100">
                        <div class="card-body d-flex flex-column justify-content-center py-4">
                            <h3 class="h6 mb-1 text-dark">{{ $category->name }}</h3>
                            <span class="small text-secondary">{{ $category->products_count }} productos</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Novedades</h2>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-dark">Ver todos</a>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @foreach ($featured as $product)
            <div class="col">
                <x-product-card :product="$product" />
            </div>
        @endforeach
    </div>
</section>
@endsection
