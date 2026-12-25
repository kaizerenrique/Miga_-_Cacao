<x-landing.layout>
    <x-landing.hero />
    <x-landing.categories :categories="$categories" />
    <x-landing.featured-products :products="$featuredProducts" :bcv-rate="$bcvRate" />
    <x-landing.about />
    <x-landing.gallery />
    <x-landing.contact />
</x-landing.layout>
