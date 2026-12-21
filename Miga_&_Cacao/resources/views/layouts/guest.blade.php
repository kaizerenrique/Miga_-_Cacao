@php
    $brandLogo = asset('images/brand/' . rawurlencode('logotipo oficial para Miga & Cacao.png'));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Miga & Cacao') }}</title>

        <link rel="icon" type="image/png" href="{{ $brandLogo }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700,800|lato:300,400,700,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="bg-cream font-body text-espresso antialiased">
        <div class="font-body text-espresso antialiased selection:bg-caramel/30 selection:text-espresso">
            {{ $slot }}
        </div>

        @livewireScripts
    </body>
</html>
