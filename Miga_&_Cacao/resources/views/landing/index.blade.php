@php
    $brandLogo = asset('images/brand/'.rawurlencode('logotipo oficial para Miga & Cacao.png'));

    $organization = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Bakery',
        'name' => 'Miga & Cacao',
        'slogan' => 'Ingredientes para crear, sabores para disfrutar.',
        'url' => route('home'),
        'logo' => $brandLogo,
        'image' => asset('images/landing/hero.jpg'),
        'telephone' => '+584129918810',
        'email' => 'hola@migaycacao.com',
        'priceRange' => '$$',
        'address' => ! empty($storeAddress['formatted']) ? array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $storeAddress['formatted'],
            'addressLocality' => $storeAddress['ciudad'] ?? null,
            'addressRegion' => $storeAddress['estado'] ?? null,
            'addressCountry' => 'VE',
        ]) : null,
    ], fn ($value) => $value !== null);

    $website = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'Miga & Cacao',
        'url' => route('home'),
    ];
@endphp

<x-landing.layout
    :store-address="$storeAddress"
    :canonical="route('home')"
    :json-ld="[$organization, $website]"
>
    <x-landing.hero />
    <x-landing.categories :categories="$categories" />
    <x-landing.featured-products :products="$featuredProducts" :bcv-rate="$bcvRate" />
    <x-landing.about />
    <x-landing.gallery />
    <x-landing.contact :store-address="$storeAddress" />
</x-landing.layout>
