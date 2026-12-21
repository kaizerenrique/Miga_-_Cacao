@php
    $values = [
        [
            'title' => 'Insumos con criterio',
            'text' => 'Elegimos productos de calidad para que cada receta salga como la imaginaste.',
        ],
        [
            'title' => 'Hecho a mano',
            'text' => 'Cada pastel y postre se elabora por encargo, cuidando sabor, textura y presentación.',
        ],
        [
            'title' => 'Atención cercana',
            'text' => 'Te acompañamos con ideas, porciones y detalles para que tu pedido sea especial.',
        ],
    ];
@endphp

<section id="nosotros" class="overflow-hidden bg-ivory py-20 lg:py-28">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 sm:px-8 lg:grid-cols-2 lg:gap-20 lg:px-10">
        <div class="relative mx-auto w-full max-w-xl" data-reveal>
            <div class="absolute -left-4 -top-4 h-40 w-40 rounded-tl-[2rem] border-l-2 border-t-2 border-gold/70 sm:-left-6 sm:-top-6" aria-hidden="true"></div>

            <img
                src="{{ asset('images/landing/about.jpg') }}"
                alt="Interior cálido de un obrador artesanal con repostería recién horneada"
                loading="lazy"
                class="relative aspect-square w-full rounded-[2rem] object-cover shadow-soft"
            >

            <div class="absolute -bottom-6 -right-2 rounded-2xl bg-espresso px-6 py-5 text-cream shadow-soft sm:-right-6">
                <p class="font-display text-2xl text-gold">Miga &amp; Cacao</p>
                <p class="mt-1 text-[0.62rem] font-bold uppercase tracking-[0.22em] text-cream/70">Insumos y repostería</p>
            </div>
        </div>

        <div data-reveal>
            <x-landing.section-heading
                align="left"
                eyebrow="Sobre nosotros"
                title="Un obrador pequeño, con alma de repostería"
            />

            <div class="mt-6 space-y-4 text-base leading-relaxed text-chocolate/80 sm:text-lg">
                <p>
                    En Miga &amp; Cacao creemos que los mejores momentos empiezan en la cocina:
                    con harina en las manos, el aroma del cacao y una receta que se comparte.
                </p>
                <p>
                    Ofrecemos una selección cuidada de insumos para repostería y elaboramos
                    pasteles y postres por encargo, siempre con dedicación artesanal y atención cercana.
                </p>
            </div>

            <ul class="mt-8 space-y-4">
                @foreach ($values as $value)
                    <li class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-cream text-cacao">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-display text-lg font-semibold text-espresso">{{ $value['title'] }}</p>
                            <p class="mt-0.5 text-sm leading-relaxed text-chocolate/75">{{ $value['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <p class="mt-8 border-l-2 border-caramel pl-5 font-display text-xl italic leading-relaxed text-cacao">
                “Ingredientes para crear, sabores para disfrutar.”
            </p>

            <div class="mt-8">
                <a href="#contacto" class="btn-brand">
                    Conversemos
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
