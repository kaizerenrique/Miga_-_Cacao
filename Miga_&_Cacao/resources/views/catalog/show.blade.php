@php
    $category = $product->category;
    $metaDescription = $product->short_description
        ?: \Illuminate\Support\Str::limit((string) $product->description, 155)
        ?: 'Insumos de repostería y postres artesanales de Miga & Cacao.';

    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => $metaDescription,
        'image' => [$product->image_url],
        'sku' => 'MC-'.$product->id,
        'brand' => ['@type' => 'Brand', 'name' => 'Miga & Cacao'],
        'offers' => [
            '@type' => 'Offer',
            'url' => route('products.show', $product),
            'price' => number_format((float) $product->price, 2, '.', ''),
            'priceCurrency' => 'USD',
            'availability' => $product->isInStock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ],
    ];
@endphp

<x-landing.layout
    :title="$product->name.' — Miga & Cacao'"
    :description="\Illuminate\Support\Str::limit($metaDescription, 155)"
    :image="$product->image_url"
    :canonical="route('products.show', $product)"
    og-type="product"
    :json-ld="$productSchema"
    :store-address="$storeAddress"
>
    <section class="relative overflow-hidden bg-cream pb-16 pt-28 lg:pb-24 lg:pt-36">
        <div class="pointer-events-none absolute -left-24 bottom-0 h-96 w-96 rounded-full bg-caramel/10 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <nav aria-label="Ruta de navegación" class="flex flex-wrap items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-chocolate/60">
                <a href="{{ route('home') }}" class="transition hover:text-cacao">Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('catalog.index') }}" class="transition hover:text-cacao">Catálogo</a>
                @if ($category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="transition hover:text-cacao">
                        {{ $category->name }}
                    </a>
                @endif
                <span aria-hidden="true">/</span>
                <span class="text-cacao">{{ $product->name }}</span>
            </nav>

            <div class="mt-8 grid gap-10 lg:grid-cols-[1.05fr_.95fr] lg:gap-16">
                <div class="relative" data-reveal>
                    <div class="absolute -inset-3 -z-10 rotate-1 rounded-[2.25rem] border border-gold/50" aria-hidden="true"></div>

                    <figure class="overflow-hidden rounded-[2rem] bg-ivory shadow-soft">
                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->name }}"
                            width="1200"
                            height="1200"
                            fetchpriority="high"
                            class="aspect-square w-full object-cover"
                        >
                    </figure>
                </div>

                <div data-reveal>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-ivory px-3 py-1.5 text-[0.62rem] font-bold uppercase tracking-[0.18em] text-cacao shadow-sm">
                            {{ $product->typeLabel() }}
                        </span>

                        @if ($category)
                            <a
                                href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                                class="rounded-full bg-ivory px-3 py-1.5 text-[0.62rem] font-bold uppercase tracking-[0.18em] text-chocolate/70 shadow-sm transition hover:text-cacao"
                            >
                                {{ $category->name }}
                            </a>
                        @endif
                    </div>

                    <h1 class="mt-5 font-display text-4xl font-semibold leading-tight text-espresso sm:text-5xl">
                        {{ $product->name }}
                    </h1>

                    @if ($product->short_description)
                        <p class="mt-4 text-lg leading-relaxed text-chocolate/80">
                            {{ $product->short_description }}
                        </p>
                    @endif

                    <div class="mt-7">
                        <livewire:cart.product-purchase :product="$product" />
                    </div>

                    @if ($product->description)
                        <div class="mt-8">
                            <h2 class="font-display text-2xl font-semibold text-espresso">Descripción</h2>
                            <span class="mt-3 block h-px w-12 rounded-full bg-gold" aria-hidden="true"></span>
                            <div class="mt-4 space-y-4 text-base leading-relaxed text-chocolate/80">
                                {!! nl2br(e($product->description)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section class="bg-ivory py-16 lg:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                <x-landing.section-heading
                    align="left"
                    eyebrow="Sigue explorando"
                    title="También te puede interesar"
                />

                <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($relatedProducts as $related)
                        <x-landing.product-card
                            :image-url="$related->image_url"
                            :title="$related->name"
                            :tag="$related->category?->name ?? 'Producto'"
                            :description="$related->short_description ?? ''"
                            :price="$related->formattedPrice()"
                            :bs-price="$related->formattedBolivarsPrice($bcvRate)"
                            :status="$related->stockStatusLabel()"
                            :href="route('products.show', $related)"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-landing.layout>
