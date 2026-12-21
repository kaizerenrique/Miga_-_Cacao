@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-caramel text-sm font-medium leading-5 text-espresso focus:outline-none focus:border-caramel transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-chocolate/70 hover:text-chocolate hover:border-caramel focus:outline-none focus:text-chocolate focus:border-caramel transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
