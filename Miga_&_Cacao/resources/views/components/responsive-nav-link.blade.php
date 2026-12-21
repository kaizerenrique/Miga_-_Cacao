@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-caramel text-start text-base font-medium text-cacao bg-cream focus:outline-none focus:text-espresso focus:bg-cream focus:border-caramel transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-chocolate/80 hover:text-espresso hover:bg-cream/50 hover:border-caramel focus:outline-none focus:text-espresso focus:bg-cream/50 focus:border-caramel transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
