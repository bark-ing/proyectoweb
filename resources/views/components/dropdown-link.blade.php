@props([
    'label' => 'Enlace',
    'href' => '#',
    'icon' => null,
])

<a {{ $attributes->merge(['class' => 'dropdown-item']) }} href="{{ $href }}">
    @if ($icon)
        <i class="bi bi-{{ $icon }} me-1"></i>
    @endif
    {{ $label }}
</a>
