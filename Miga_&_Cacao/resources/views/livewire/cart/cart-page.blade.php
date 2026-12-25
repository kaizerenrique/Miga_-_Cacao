@use('App\Support\Currency')

<div>
    @if ($statusMessage)
        <div role="status" class="mb-6 rounded-2xl border border-cacao/20 bg-cacao/10 px-5 py-4 text-sm font-medium text-cacao">
            {{ $statusMessage }}
        </div>
    @endif

    @if ($items->isEmpty())
        <div class="rounded-3xl border border-dashed border-espresso/15 bg-ivory px-6 py-16 text-center shadow-card">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-cream text-cacao">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                </svg>
            </span>

            <h2 class="mt-5 font-display text-2xl font-semibold text-espresso">Tu carrito está vacío</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-chocolate/70">
                Explora el catálogo y agrega insumos o postres por encargo para preparar tu pedido.
            </p>

            <a href="{{ route('catalog.index') }}" class="btn-brand mt-7">Explorar catálogo</a>
        </div>
    @else
        <div class="grid gap-8 lg:grid-cols-[1.6fr_.9fr] lg:items-start lg:gap-10">
            <div class="space-y-4">
                @foreach ($items as $item)
                    @php
                        $product = $item['product'];
                        $errorKey = 'quantities.'.$item['id'];
                    @endphp

                    <article
                        wire:key="cart-item-{{ $item['id'] }}"
                        class="rounded-2xl border border-espresso/10 bg-ivory p-4 shadow-card sm:p-5"
                    >
                        <div class="flex gap-4 sm:gap-5">
                            <a
                                href="{{ route('products.show', $product) }}"
                                class="h-24 w-24 shrink-0 overflow-hidden rounded-2xl bg-cream sm:h-28 sm:w-28"
                            >
                                <img
                                    src="{{ $product->image_url }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 hover:scale-105"
                                >
                            </a>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-[0.62rem] font-bold uppercase tracking-[0.18em] text-cacao">
                                            {{ $product->category?->name ?? $product->typeLabel() }}
                                        </p>
                                        <h2 class="mt-1 font-display text-xl font-semibold leading-tight text-espresso sm:text-2xl">
                                            <a href="{{ route('products.show', $product) }}" class="transition hover:text-cacao">
                                                {{ $product->name }}
                                            </a>
                                        </h2>
                                        @if (filled($product->unit))
                                            <p class="mt-1 text-xs text-chocolate/70">Presentación: {{ $product->unit }}</p>
                                        @endif
                                    </div>

                                    <button
                                        type="button"
                                        wire:click="remove({{ $item['id'] }})"
                                        wire:confirm="¿Eliminar «{{ $product->name }}» del carrito?"
                                        class="shrink-0 rounded-full border border-espresso/10 p-2 text-chocolate/60 transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel"
                                        aria-label="Eliminar {{ $product->name }} del carrito"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-espresso">{{ $product->formattedPrice() }}</p>
                                        @if ($bsPrice = $product->formattedBolivarsPrice($bcvRate))
                                            <p class="text-xs font-semibold text-chocolate/60">{{ $bsPrice }}</p>
                                        @endif
                                        <p class="mt-0.5 text-[0.68rem] text-chocolate/55">Precio unitario</p>
                                    </div>

                                    <div class="flex flex-col items-start gap-1 sm:items-center">
                                        <div class="inline-flex items-center rounded-full border border-espresso/15 bg-cream/40">
                                            <button
                                                type="button"
                                                wire:click="decrement({{ $item['id'] }})"
                                                class="flex h-9 w-9 items-center justify-center rounded-l-full text-espresso transition hover:bg-cream disabled:cursor-not-allowed disabled:opacity-40"
                                                aria-label="Disminuir cantidad de {{ $product->name }}"
                                                @disabled($item['quantity'] <= 1)
                                            >
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                                </svg>
                                            </button>

                                            <input
                                                type="number"
                                                min="0"
                                                max="{{ $item['max_quantity'] }}"
                                                wire:model="quantities.{{ $item['id'] }}"
                                                wire:change="syncQuantity({{ $item['id'] }})"
                                                class="h-9 w-14 border-0 bg-transparent px-1 text-center text-sm font-semibold text-espresso focus:outline-none focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                                                aria-label="Cantidad de {{ $product->name }}"
                                            >

                                            <button
                                                type="button"
                                                wire:click="increment({{ $item['id'] }})"
                                                class="flex h-9 w-9 items-center justify-center rounded-r-full text-espresso transition hover:bg-cream disabled:cursor-not-allowed disabled:opacity-40"
                                                aria-label="Aumentar cantidad de {{ $product->name }}"
                                                @disabled($item['quantity'] >= $item['max_quantity'])
                                            >
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                            </button>
                                        </div>

                                        @if ($item['stock_warning'])
                                            <p class="text-[0.68rem] font-semibold text-red-700">
                                                Solo {{ $item['max_quantity'] }} disponibles. Ajusta la cantidad.
                                            </p>
                                        @elseif ($product->isMadeToOrder())
                                            <p class="text-[0.68rem] text-chocolate/55">Hecho por encargo</p>
                                        @else
                                            <p class="text-[0.68rem] text-chocolate/55">
                                                Stock disponible: {{ $item['max_quantity'] }}
                                            </p>
                                        @endif

                                        @error($errorKey)
                                            <p class="text-[0.68rem] font-semibold text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="text-right">
                                        <p class="font-display text-xl font-semibold text-espresso">
                                            {{ Currency::usd($item['subtotal']) }}
                                        </p>
                                        @if ($bcvRate)
                                            <p class="text-xs font-semibold text-chocolate/60">
                                                {{ Currency::bolivars($item['subtotal'] * $bcvRate) }}
                                            </p>
                                        @endif
                                        <p class="mt-0.5 text-[0.68rem] text-chocolate/55">Subtotal</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <a href="{{ route('catalog.index') }}" class="text-xs font-bold uppercase tracking-[0.18em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                        Seguir comprando
                    </a>
                </div>
            </div>

            <aside class="lg:sticky lg:top-28">
                <div class="rounded-3xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
                    <h2 class="font-display text-2xl font-semibold text-espresso">Resumen del pedido</h2>
                    <span class="mt-3 block h-px w-12 rounded-full bg-gold" aria-hidden="true"></span>

                    <dl class="mt-6 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-chocolate/75">Productos ({{ $items->sum('quantity') }})</dt>
                            <dd class="font-semibold text-espresso">{{ Currency::usd($subtotalUsd) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-chocolate/75">Entrega</dt>
                            <dd class="text-xs font-semibold text-cacao">Se elige en el checkout</dd>
                        </div>
                    </dl>

                    <div class="mt-5 border-t border-espresso/10 pt-5">
                        <div class="flex items-end justify-between gap-4">
                            <span class="text-sm font-bold uppercase tracking-[0.16em] text-cacao">Total</span>
                            <div class="text-right">
                                <p class="font-display text-3xl font-semibold text-espresso">{{ Currency::usd($subtotalUsd) }}</p>
                                @if ($subtotalBs !== null)
                                    <p class="mt-1 text-sm font-semibold text-chocolate/70">{{ Currency::bolivars($subtotalBs) }}</p>
                                @endif
                            </div>
                        </div>

                        @if ($bcvRate)
                            <p class="mt-3 text-xs leading-relaxed text-chocolate/60">
                                Tasa BCV referencial:
                                <span class="font-semibold text-cacao">{{ Currency::bolivars($bcvRate) }} por USD</span>.
                                La tasa se guarda al confirmar el pedido.
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn-brand mt-6 w-full">
                        Finalizar compra
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    @guest
                        <p class="mt-3 text-center text-xs leading-relaxed text-chocolate/65">
                            Para finalizar tu compra necesitas
                            <a href="{{ route('login') }}" class="font-semibold text-cacao underline decoration-caramel decoration-2 underline-offset-4 hover:text-caramel">iniciar sesión</a>
                            o crear una cuenta.
                        </p>
                    @endguest
                </div>
            </aside>
        </div>
    @endif
</div>
