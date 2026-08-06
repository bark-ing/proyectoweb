@php
    $idsCrudos = json_decode(request()->cookie('ultimos_productos_vistos', '[]'), true) ?? [];
    $recent = [];
    if (!empty($idsCrudos)) {
        $recent = App\Models\Product::whereIn('id', $idsCrudos)
            ->where('is_active', true)
            ->get()
            ->sortBy(fn ($p) => array_search($p->id, $idsCrudos));
    }
@endphp

@if (!empty($idsCrudos) && $recent->isNotEmpty())
    <section class="mt-5">
        <h2 class="h4 mb-3">Productos que viste recientemente</h2>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
            @foreach ($recent as $recentProduct)
                <div class="col">
                    <x-product-card :product="$recentProduct" />
                </div>
            @endforeach
        </div>
    </section>
@endif
