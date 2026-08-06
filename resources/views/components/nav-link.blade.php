@props([
    'href' => '#',
    'active' => false,
])

<a {{ $attributes->merge(['class' => 'nav-link ' . ($active ? 'active' : '')]) }} href="{{ $href }}">
    {{ $slot }}
</a>
