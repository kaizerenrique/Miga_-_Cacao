@props([
    'title' => 'Miga & Cacao — Insumos y repostería artesanal',
    'description' => 'Miga & Cacao: insumos de repostería seleccionados y pasteles y postres artesanales por encargo. Ingredientes para crear, sabores para disfrutar.',
    'image' => null,
    'canonical' => null,
    'robots' => null,
    'ogType' => 'website',
    'storeAddress' => null,
    'jsonLd' => null,
])

@php
    $brandLogo = asset('images/brand/' . rawurlencode('logotipo oficial para Miga & Cacao.png'));
    $socialImage = $image ?: asset('images/landing/hero.jpg');
    $canonicalUrl = $canonical ?: url()->current();
    $schemas = [];

    if ($jsonLd) {
        $schemas = array_is_list($jsonLd) ? $jsonLd : [$jsonLd];
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#291A16">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    @if ($robots)
        <meta name="robots" content="{{ $robots }}">
    @else
        <meta name="robots" content="index, follow">
    @endif

    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="Miga & Cacao">
    <meta property="og:locale" content="es_VE">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $socialImage }}">

    @foreach ($schemas as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach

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
