@props(['product'])

<div class="card h-100 shadow-sm product-card">
    <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
        <img src="{{ asset($product->image ?? 'images/products/placeholder.svg') }}"
            class="card-img-top product-img" alt="{{ $product->name }}">
    </a>
    <div class="card-body d-flex flex-column">
        <span class="badge text-bg-secondary badge-stock align-self-start mb-2">{{ $product->category->name }}</span>
        <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark">
            <h2 class="h6 card-title">{{ $product->name }}</h2>
        </a>
        <p class="price mb-2">${{ number_format($product->price, 2) }}</p>
        <div class="mt-auto">
            @if ($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-dark btn-sm w-100">Agregar al carrito</button>
                </form>
            @else
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled>Agotado</button>
            @endif
        </div>
    </div>
</div>
