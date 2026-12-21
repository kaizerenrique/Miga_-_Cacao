@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-cacao/30 focus:border-caramel focus:ring-caramel rounded-md shadow-sm']) !!}>
