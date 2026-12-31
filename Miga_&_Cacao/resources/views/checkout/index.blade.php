<x-landing.layout
    title="Checkout — Miga & Cacao"
    robots="noindex, nofollow"
    :store-address="$storeAddress"
>
    <section class="relative overflow-hidden bg-cream pb-12 pt-28 lg:pb-16 lg:pt-36">
        <div class="pointer-events-none absolute -left-24 bottom-0 h-96 w-96 rounded-full bg-caramel/10 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <nav aria-label="Ruta de navegación" class="flex flex-wrap items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-chocolate/60">
                <a href="{{ route('home') }}" class="transition hover:text-cacao">Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('catalog.index') }}" class="transition hover:text-cacao">Catálogo</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('cart.index') }}" class="transition hover:text-cacao">Carrito</a>
                <span aria-hidden="true">/</span>
                <span class="text-cacao">Checkout</span>
            </nav>

            <div data-reveal class="mt-6 max-w-2xl">
                <p class="eyebrow text-cacao">Último paso</p>
                <h1 class="mt-4 font-display text-4xl font-semibold leading-tight text-espresso sm:text-5xl">
                    Finalizar pedido
                </h1>
                <span class="mt-5 block h-px w-16 rounded-full bg-gold" aria-hidden="true"></span>
                <p class="mt-4 text-base leading-relaxed text-chocolate/75 sm:text-lg">
                    Confirma tus datos, elige la entrega y registra tu pago para dejar el pedido en revisión.
                </p>
            </div>
        </div>
    </section>

    <section class="bg-ivory py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <livewire:cart.checkout-form />
        </div>
    </section>
</x-landing.layout>
