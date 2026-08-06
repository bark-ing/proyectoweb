@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<h1 class="h3 mb-4">Catálogo de productos</h1>

<div class="row g-4">
    <div class="col-lg-3">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="h6 mb-0">Filtros</h2>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('products.index') }}">
                    <div class="mb-3">
                        <label for="search" class="form-label small fw-semibold">Buscar por nombre</label>
                        <input type="text" name="search" id="search" class="form-control form-control-sm"
                            value="{{ request('search') }}" placeholder="Ej. vestido">
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label small fw-semibold">Categoría</label>
                        <select name="category_id" id="category_id" class="form-select form-select-sm">
                            <option value="">Todas</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="min_price" class="form-label small fw-semibold">Precio mínimo</label>
                        <input type="number" step="0.01" min="0" name="min_price" id="min_price"
                            class="form-control form-control-sm" value="{{ request('min_price') }}">
                    </div>

                    <div class="mb-3">
                        <label for="max_price" class="form-label small fw-semibold">Precio máximo</label>
                        <input type="number" step="0.01" min="0" name="max_price" id="max_price"
                            class="form-control form-control-sm" value="{{ request('max_price') }}">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark btn-sm">Aplicar filtros</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <p class="text-secondary">{{ $products->total() }} producto(s) encontrado(s)</p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
            @forelse ($products as $product)
                <div class="col">
                    <x-product-card :product="$product" />
                </div>
            @empty
                <div class="col-12 text-center text-secondary py-5">
                    <p>No se encontraron productos con los filtros seleccionados.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
