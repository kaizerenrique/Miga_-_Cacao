@props(['image', 'title', 'description', 'href' => '#productos'])

<a
    href="{{ $href }}"
    class="group relative isolate block overflow-hidden rounded-[1.75rem] bg-espresso shadow-card focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel focus-visible:ring-offset-2 focus-visible:ring-offset-ivory"
    data-reveal
>
    <div class="aspect-[4/5] overflow-hidden">
        <img
            src="{{ asset('images/landing/' . $image) }}"
            alt="{{ $title }}"
            loading="lazy"
            class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-110"
        >
    </div>

    <div class="absolute inset-0 bg-gradient-to-t from-espresso via-espresso/50 to-transparent" aria-hidden="true"></div>

    <div class="absolute inset-x-0 bottom-0 p-6">
        <span class="mb-3 block h-px w-10 bg-gold" aria-hidden="true"></span>
        <h3 class="font-display text-2xl font-semibold leading-tight text-cream">{{ $title }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-cream/75">{{ $description }}</p>
        <span class="mt-4 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.2em] text-gold transition-all duration-300 group-hover:gap-3">
            Ver más
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </span>
    </div>
</a>
