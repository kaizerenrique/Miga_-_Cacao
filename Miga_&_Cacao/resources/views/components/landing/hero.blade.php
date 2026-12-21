<section id="inicio" class="relative overflow-hidden bg-cream pt-24 lg:pt-32">
    <div class="pointer-events-none absolute -right-24 top-24 h-[28rem] w-[28rem] rounded-full bg-gold/15 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-28 bottom-0 h-80 w-80 rounded-full bg-caramel/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-5 pb-16 sm:px-8 lg:grid-cols-[1.1fr_.9fr] lg:gap-16 lg:px-10 lg:pb-24">
        <div data-reveal>
            <p class="eyebrow text-cacao">Insumos y repostería artesanal</p>

            <h1 class="mt-5 font-display text-[2.5rem] font-semibold leading-[1.08] text-espresso sm:text-5xl lg:text-[3.4rem]">
                Ingredientes para <em class="font-normal italic text-caramel">crear</em>,<br class="hidden sm:block">
                sabores para <em class="font-normal italic text-caramel">disfrutar</em>.
            </h1>

            <p class="mt-6 max-w-xl text-base leading-relaxed text-chocolate/85 sm:text-lg">
                Una selección cuidadosa de insumos para repostería y postres artesanales hechos por encargo.
                Todo lo que necesitas para hornear, crear y compartir momentos deliciosos.
            </p>

            <div class="mt-9 flex flex-wrap items-center gap-4">
                <a href="#productos" class="btn-brand">
                    Explorar productos
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
                <a href="#nosotros" class="btn-outline-brand">Conoce nuestra historia</a>
            </div>

            <dl class="mt-12 grid max-w-lg grid-cols-3 gap-4 border-t border-espresso/10 pt-7 sm:gap-6">
                <div>
                    <dt class="font-display text-xl font-semibold text-espresso sm:text-2xl lg:text-3xl">100%</dt>
                    <dd class="mt-1 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">Artesanal</dd>
                </div>
                <div>
                    <dt class="font-display text-xl font-semibold text-espresso sm:text-2xl lg:text-3xl">A medida</dt>
                    <dd class="mt-1 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">Por encargo</dd>
                </div>
                <div>
                    <dt class="font-display text-xl font-semibold text-espresso sm:text-2xl lg:text-3xl">Selección</dt>
                    <dd class="mt-1 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">De calidad</dd>
                </div>
            </dl>
        </div>

        <div class="relative mx-auto w-full max-w-md lg:max-w-lg" data-reveal>
            <div class="absolute -inset-3 -z-10 rotate-2 rounded-[2.25rem] rounded-tr-[6rem] border border-gold/60" aria-hidden="true"></div>

            <figure class="relative overflow-hidden rounded-[2rem] rounded-tr-[6rem] shadow-soft">
                <img
                    src="{{ asset('images/landing/hero.jpg') }}"
                    alt="Pastel de chocolate decorado artesanalmente con virutas de cacao"
                    width="1200"
                    height="1500"
                    fetchpriority="high"
                    class="h-[430px] w-full object-cover sm:h-[540px] lg:h-[620px]"
                >
                <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-espresso/90 via-espresso/45 to-transparent p-6 pt-20 text-cream sm:p-8 sm:pt-24">
                    <p class="font-display text-2xl leading-snug">Hecho a mano, con calma.</p>
                    <p class="mt-1.5 text-sm text-cream/80">Chocolate, cacao y detalles que enamoran.</p>
                </figcaption>
            </figure>

            <div class="absolute -left-4 top-8 hidden rounded-2xl bg-espresso px-5 py-4 text-cream shadow-soft sm:block lg:-left-8">
                <p class="text-[0.62rem] font-bold uppercase tracking-[0.22em] text-gold">Repostería</p>
                <p class="mt-1 font-display text-lg">por encargo</p>
            </div>
        </div>
    </div>
</section>
