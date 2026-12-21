@props(['variant' => 'primary'])

@php
    $variants = [
        'primary' => 'bg-espresso text-cream shadow-card hover:bg-chocolate',
        'secondary' => 'border border-cacao/30 bg-ivory text-chocolate shadow-sm hover:bg-cream/50',
    ];
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-md px-4 py-2 text-xs font-semibold uppercase tracking-widest transition ease-in-out duration-150 focus:outline-none focus:ring-2 focus:ring-caramel focus:ring-offset-2 '.($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</a>
