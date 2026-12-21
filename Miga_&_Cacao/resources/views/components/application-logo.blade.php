@props(['alt' => 'Miga & Cacao — Ingredientes para crear, sabores para disfrutar'])

@php
    $logoUrl = asset('images/brand/' . rawurlencode('logotipo oficial para Miga & Cacao.png'));
@endphp

<img
    src="{{ $logoUrl }}"
    alt="{{ $alt }}"
    width="1536"
    height="1024"
    {{ $attributes->merge(['class' => 'w-auto']) }}
>
