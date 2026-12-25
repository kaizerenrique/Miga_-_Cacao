@props([
    'imageUrl',
    'title',
    'description',
    'tag' => 'Por encargo',
    'price' => null,
    'bsPrice' => null,
    'status' => null,
    'href' => '#contacto',
    'cta' => 'Ver producto',
])

<article
    class="group flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-espresso/10 bg-ivory shadow-card transition duration-300 hover:-translate-y-1 hover:border-gold/70 hover:shadow-soft"
    data-reveal
>
    <div class="relative aspect-square overflow-hidden">
        <img
            src="{{ $imageUrl }}"
            alt="{{ $title }}"
            loading="lazy"
            class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105"
        >
        <span class="absolute left-4 top-4 max-w-[75%] truncate rounded-full bg-cream/95 px-3 py-1.5 text-[0.62rem] font-bold uppercase tracking-[0.18em] text-cacao shadow-sm backdrop-blur">
            {{ $tag }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="font-display text-2xl font-semibold leading-tight text-espresso">
            <a href="{{ $href }}" class="transition hover:text-cacao">{{ $title }}</a>
        </h3>
        <p class="mt-2.5 flex-1 text-sm leading-relaxed text-chocolate/80">{{ $description }}</p>

        @if ($status)
            <p class="mt-3 text-xs font-semibold text-cacao">{{ $status }}</p>
        @endif

        @if ($price)
            <div class="mt-4">
                <p class="font-display text-2xl font-semibold text-caramel">{{ $price }}</p>

                @if ($bsPrice)
                    <p class="mt-0.5 text-sm font-semibold text-chocolate/75">{{ $bsPrice }}</p>
                @endif
            </div>
        @endif

        <a href="{{ $href }}" class="mt-4 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao transition-all duration-300 group-hover:gap-3 hover:text-caramel">
            {{ $cta }}
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</article>
