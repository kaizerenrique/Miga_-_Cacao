@php
    $gallery = [
        [
            'file' => 'gallery-1.jpg',
            'alt' => 'Tarta artesanal con crema tostada',
            'caption' => 'Tarta de crema tostada',
        ],
        [
            'file' => 'gallery-2.jpg',
            'alt' => 'Vitrina de bollería y repostería recién horneada',
            'caption' => 'Recién horneado',
        ],
        [
            'file' => 'gallery-3.jpg',
            'alt' => 'Cupcake decorado con crema y chispas de colores',
            'caption' => 'Cupcakes',
        ],
        [
            'file' => 'gallery-4.jpg',
            'alt' => 'Porción de cheesecake sobre un plato oscuro',
            'caption' => 'Cheesecake',
        ],
        [
            'file' => 'gallery-5.jpg',
            'alt' => 'Canasta de panes artesanales',
            'caption' => 'Pan artesanal',
        ],
        [
            'file' => 'gallery-6.jpg',
            'alt' => 'Torta de capas con frutos rojos',
            'caption' => 'Torta de frutos rojos',
        ],
    ];
@endphp

<section id="galeria" class="relative overflow-hidden bg-espresso py-20 text-cream lg:py-28">
    <div class="pointer-events-none absolute -left-32 top-10 h-72 w-72 rounded-full bg-caramel/10 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-gold/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
        <x-landing.section-heading
            tone="dark"
            eyebrow="Nuestra vitrina"
            title="Sabores que hablan por sí solos"
            description="Una mirada a los postres y detalles que salen de nuestro obrador."
        />

        <div class="mt-12 columns-2 gap-3 sm:gap-4 md:columns-3 lg:mt-16">
            @foreach ($gallery as $item)
                <button
                    type="button"
                    class="group relative mb-3 block w-full overflow-hidden rounded-2xl focus:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-espresso sm:mb-4"
                    data-lightbox-trigger
                    data-lightbox-src="{{ asset('images/landing/' . $item['file']) }}"
                    data-lightbox-alt="{{ $item['alt'] }}"
                    data-lightbox-caption="{{ $item['caption'] }}"
                    aria-label="Ampliar imagen: {{ $item['caption'] }}"
                >
                    <img
                        src="{{ asset('images/landing/' . $item['file']) }}"
                        alt="{{ $item['alt'] }}"
                        loading="lazy"
                        class="w-full transition duration-700 ease-out group-hover:scale-105"
                    >
                    <span class="absolute inset-0 flex items-end justify-between gap-3 bg-gradient-to-t from-espresso/85 via-espresso/0 to-transparent p-4 opacity-0 transition duration-300 group-hover:opacity-100">
                        <span class="text-left font-display text-base text-cream sm:text-lg">{{ $item['caption'] }}</span>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-cream/95 text-espresso">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                            </svg>
                        </span>
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    <div
        data-lightbox
        class="fixed inset-0 z-[70] hidden items-center justify-center bg-espresso/95 p-4 backdrop-blur-sm sm:p-8"
        role="dialog"
        aria-modal="true"
        aria-label="Vista ampliada de la galería"
    >
        <button
            type="button"
            data-lightbox-close
            class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full border border-cream/25 text-cream transition hover:bg-cream hover:text-espresso focus:outline-none focus-visible:ring-2 focus-visible:ring-gold sm:right-8 sm:top-8"
            aria-label="Cerrar imagen"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>

        <figure class="flex max-h-full max-w-4xl flex-col items-center gap-4">
            <img data-lightbox-image src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" class="max-h-[78vh] w-auto rounded-2xl object-contain shadow-soft">
            <figcaption data-lightbox-caption class="text-center font-display text-lg text-cream"></figcaption>
        </figure>
    </div>
</section>
