<x-landing.layout :store-address="$storeAddress">
    <x-landing.hero />
    <x-landing.categories :categories="$categories" />
    <x-landing.featured-products :products="$featuredProducts" :bcv-rate="$bcvRate" />
    <x-landing.about />
    <x-landing.gallery />
    <x-landing.contact :store-address="$storeAddress" />
</x-landing.layout>
