@props([
    'title' => 'Miga & Cacao — Insumos y repostería artesanal',
    'storeAddress' => null,
])

@php
    $brandLogo = asset('images/brand/' . rawurlencode('logotipo oficial para Miga & Cacao.png'));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>
    <meta name="description" content="Miga & Cacao: insumos de repostería seleccionados y pasteles y postres artesanales por encargo. Ingredientes para crear, sabores para disfrutar.">
    <meta name="theme-color" content="#291A16">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="Ingredientes para crear, sabores para disfrutar.">
    <meta property="og:image" content="{{ asset('images/landing/hero.jpg') }}">

    <link rel="icon" type="image/png" href="{{ $brandLogo }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700,800|playfair-display-sc:400,700|lato:300,400,700,900&display=swap" rel="stylesheet" />

    <script>
        document.documentElement.classList.add('js');
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="bg-ivory font-body text-espresso antialiased selection:bg-caramel/30 selection:text-espresso">
    <a href="#contenido-principal" class="sr-only z-[60] rounded-full bg-espresso px-5 py-3 text-sm font-bold text-cream focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Saltar al contenido
    </a>

    <x-landing.header :logo="$brandLogo" />

    <main id="contenido-principal">
        {{ $slot }}
    </main>

    <x-landing.footer :logo="$brandLogo" :address="$storeAddress['formatted'] ?? null" :reference="$storeAddress['reference'] ?? null" />

    @livewireScripts
</body>
</html>
