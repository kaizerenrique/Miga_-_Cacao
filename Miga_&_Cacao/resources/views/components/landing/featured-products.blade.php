@props(['products', 'bcvRate' => null])

<section id="productos" class="bg-cream py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <x-landing.section-heading
                align="left"
                eyebrow="Favoritos de la casa"
                title="Productos destacados"
                description="Postres hechos por encargo, con ingredientes seleccionados y ese toque casero que se nota en cada bocado."
            />

            <a href="{{ route('catalog.index') }}" class="btn-outline-brand shrink-0 self-start lg:self-auto">Ver catálogo completo</a>
        </div>

        @if ($products->isEmpty())
            <p class="mt-12 text-center text-sm text-chocolate/70 lg:mt-16">
                Muy pronto estaremos publicando nuestros productos destacados.
            </p>
        @else
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:mt-16 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-landing.product-card
                        :image-url="$product->image_url"
                        :title="$product->name"
                        :tag="$product->category?->name ?? 'Producto'"
                        :description="$product->short_description ?? ''"
                        :price="$product->formattedPrice()"
                        :bs-price="$product->formattedBolivarsPrice($bcvRate)"
                        :status="$product->stockStatusLabel()"
                        :href="route('products.show', $product)"
                    />
                @endforeach
            </div>

            @if ($bcvRate)
                <p class="mt-6 text-center text-xs leading-relaxed text-chocolate/65">
                    Precios en bolívares calculados a la tasa oficial del BCV:
                    <span class="font-semibold text-cacao">Bs. {{ number_format($bcvRate, 2, ',', '.') }} por USD</span>.
                    Montos referenciales sujetos a la variación del día.
                </p>
            @endif
        @endif

        <div class="mt-10 flex flex-col items-center justify-between gap-4 rounded-3xl border border-espresso/10 bg-ivory px-6 py-6 text-center sm:flex-row sm:text-left lg:mt-14 lg:px-8">
            <p class="text-sm leading-relaxed text-chocolate/80">
                <span class="font-display text-xl font-semibold text-espresso">¿Buscas insumos para tu próxima receta?</span><br>
                También tenemos harinas, coberturas y detalles para tu obrador.
            </p>
            <a href="{{ route('catalog.index') }}" class="shrink-0 text-[0.7rem] font-bold uppercase tracking-[0.2em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                Ver catálogo
            </a>
        </div>
    </div>
</section>
