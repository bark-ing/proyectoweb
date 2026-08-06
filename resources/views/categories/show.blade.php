@extends('layouts.app')

@section('title', $category->name)

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
        <li class="breadcrumb-item active">{{ $category->name }}</li>
    </ol>
</nav>

<h1 class="h3 mb-1">{{ $category->name }}</h1>
<p class="text-secondary mb-4">{{ $category->description }}</p>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
    @forelse ($products as $product)
        <div class="col">
            <x-product-card :product="$product" />
        </div>
    @empty
        <div class="col-12 text-center text-secondary py-5">
            <p>No hay productos en esta categoría.</p>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection
