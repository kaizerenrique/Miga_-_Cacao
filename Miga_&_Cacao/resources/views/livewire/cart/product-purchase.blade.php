@php
    $whatsappMessage = urlencode("Hola, me interesa «{$product->name}» (".route('products.show', $product).'). ¿Me pueden dar más información?');
    $statusTone = $product->isMadeToOrder()
        ? 'bg-gold/25 text-chocolate'
        : ($inStock ? 'bg-cacao/10 text-cacao' : 'bg-chocolate/10 text-chocolate/70');
    $category = $product->category;
@endphp

<div class="rounded-3xl border border-espresso/10 bg-ivory p-6 shadow-card">
    <p class="font-display text-4xl font-semibold text-caramel">
        {{ $product->formattedPrice() }}
    </p>

    @if ($bsPrice)
        <p class="mt-1 text-base font-semibold text-chocolate/75">{{ $bsPrice }}</p>
        <p class="mt-1 text-xs text-chocolate/60">
            Calculado a la tasa oficial del BCV del día.
        </p>
    @endif

    <div class="mt-5 flex flex-wrap items-center gap-3 border-t border-espresso/10 pt-5">
        <span class="rounded-full px-3 py-1.5 text-[0.65rem] font-bold uppercase tracking-[0.14em] {{ $statusTone }}">
            {{ $product->stockStatusLabel() }}
        </span>

        @if (filled($product->unit))
            <span class="text-xs font-semibold text-chocolate/70">
                Presentación: {{ $product->unit }}
            </span>
        @endif
    </div>

    @if ($inStock)
        <form wire:submit="addToCart" class="mt-6 space-y-3">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="sm:w-28">
                    <label for="purchase-quantity" class="block text-[0.65rem] font-bold uppercase tracking-[0.18em] text-cacao">
                        Cantidad
                    </label>
                    <input
                        id="purchase-quantity"
                        type="number"
                        min="1"
                        max="{{ max(1, $remaining) }}"
                        wire:model="quantity"
                        class="mt-1 block w-full rounded-full border-cacao/30 bg-cream/40 px-4 py-2.5 text-center text-sm font-semibold text-espresso focus:border-caramel focus:ring-caramel"
                    >
                </div>

                <button
                    type="submit"
                    class="btn-brand flex-1 disabled:cursor-not-allowed disabled:opacity-60"
                    wire:loading.attr="disabled"
                    wire:target="addToCart"
                >
                    <span wire:loading.remove wire:target="addToCart">Agregar al carrito</span>
                    <span wire:loading wire:target="addToCart">Agregando...</span>
                </button>
            </div>

            @error('quantity')
                <p class="text-xs font-semibold text-red-700">{{ $message }}</p>
            @enderror

            @if ($statusMessage)
                <div role="status" class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-cacao/20 bg-cacao/10 px-4 py-3 text-xs font-semibold text-cacao">
                    <span>{{ $statusMessage }}</span>
                    <a href="{{ route('cart.index') }}" class="underline decoration-caramel decoration-2 underline-offset-4 hover:text-caramel">
                        Ver carrito
                    </a>
                </div>
            @endif

            @if ($inCart > 0)
                <p class="text-xs text-chocolate/65">
                    Ya tienes
                    <span class="font-semibold text-cacao">{{ $inCart }}</span>
                    {{ $inCart === 1 ? 'unidad' : 'unidades' }} en tu carrito.
                </p>
            @endif
        </form>
    @else
        <div class="mt-6 rounded-2xl border border-chocolate/15 bg-cream/50 px-4 py-4 text-sm text-chocolate/80">
            Este producto está agotado por los momentos. Escríbenos para consultar reposición.
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a
            href="https://wa.me/584129918810?text={{ $whatsappMessage }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-outline-brand flex-1 !px-4 !py-3"
        >
            {{ $inStock ? 'Consultar por WhatsApp' : 'Consultar reposición' }}
        </a>

        @if ($category)
            <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="btn-outline-brand flex-1 !px-4 !py-3">
                Ver categoría
            </a>
        @endif
    </div>

    <p class="mt-4 text-xs leading-relaxed text-chocolate/65">
        Coordinamos entregas por retiro en tienda o delivery según disponibilidad.
    </p>
</div>
