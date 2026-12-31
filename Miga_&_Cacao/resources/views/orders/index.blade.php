<x-landing.layout
    title="Mis pedidos — Miga & Cacao"
    robots="noindex, nofollow"
    :store-address="$storeAddress"
>
    <section class="relative overflow-hidden bg-cream pb-12 pt-28 lg:pb-16 lg:pt-36">
        <div class="pointer-events-none absolute -right-24 top-24 h-96 w-96 rounded-full bg-gold/15 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-5xl px-5 sm:px-8 lg:px-10">
            <nav aria-label="Ruta de navegación" class="flex flex-wrap items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-chocolate/60">
                <a href="{{ route('home') }}" class="transition hover:text-cacao">Inicio</a>
                <span aria-hidden="true">/</span>
                <span class="text-cacao">Mis pedidos</span>
            </nav>

            <div data-reveal class="mt-6 max-w-2xl">
                <p class="eyebrow text-cacao">Tu cuenta</p>
                <h1 class="mt-4 font-display text-4xl font-semibold leading-tight text-espresso sm:text-5xl">
                    Mis pedidos
                </h1>
                <span class="mt-5 block h-px w-16 rounded-full bg-gold" aria-hidden="true"></span>
                <p class="mt-4 text-base leading-relaxed text-chocolate/75 sm:text-lg">
                    Consulta el estado de tus pedidos, el pago registrado y los detalles de entrega.
                </p>
            </div>
        </div>
    </section>

    <section class="bg-ivory py-12 lg:py-16">
        <div class="mx-auto max-w-5xl px-5 sm:px-8 lg:px-10">
            @if ($orders->isEmpty())
                <div class="rounded-3xl border border-dashed border-espresso/15 bg-ivory px-6 py-16 text-center shadow-card">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-cream text-cacao">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                    </span>

                    <h2 class="mt-5 font-display text-2xl font-semibold text-espresso">Aún no tienes pedidos</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-chocolate/70">
                        Cuando realices tu primera compra podrás seguir aquí el estado de cada pedido.
                    </p>

                    <a href="{{ route('catalog.index') }}" class="btn-brand mt-7">Explorar catálogo</a>
                </div>
            @else
                <div class="space-y-5">
                    @foreach ($orders as $order)
                        @php
                            $payment = $order->latestPayment;
                        @endphp

                        <article class="rounded-2xl border border-espresso/10 bg-ivory p-5 shadow-card sm:p-6">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-display text-xl font-semibold text-espresso">{{ $order->number }}</p>
                                        <x-order-status-badge :status="$order->status" :label="$order->statusLabel()" />
                                    </div>

                                    <p class="mt-1 text-xs text-chocolate/60">
                                        Realizado el {{ $order->created_at?->format('d/m/Y H:i') }}
                                    </p>

                                    <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs text-chocolate/70">
                                        <span>
                                            {{ $order->items_count }} {{ $order->items_count === 1 ? 'producto' : 'productos' }}
                                        </span>
                                        <span>{{ $order->deliveryTypeLabel() }}</span>
                                        @if ($payment)
                                            <span class="inline-flex items-center gap-2">
                                                {{ $payment->label ?: $payment->typeLabel() }}
                                                <x-payment-status-badge :status="$payment->status" :label="$payment->statusLabel()" />
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-col items-start gap-3 sm:items-end">
                                    <div class="text-left sm:text-right">
                                        <p class="font-display text-2xl font-semibold text-espresso">{{ $order->formattedTotalUsd() }}</p>
                                        @if ($bsTotal = $order->formattedTotalBs())
                                            <p class="mt-0.5 text-xs font-semibold text-chocolate/60">{{ $bsTotal }}</p>
                                        @endif
                                    </div>

                                    <a href="{{ route('orders.confirmation', ['order' => $order]) }}" class="btn-outline-brand !px-5 !py-2.5 !text-[0.65rem]">
                                        Ver detalle
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('account.orders.repeat', $order) }}"
                                        onsubmit="return confirm('¿Agregar los productos de este pedido a tu carrito?');"
                                    >
                                        @csrf
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center rounded-full border border-espresso/15 px-5 py-2.5 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-cacao transition hover:border-caramel hover:text-caramel focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel"
                                        >
                                            Repetir pedido
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{ $orders->links('landing.partials.pagination', ['itemLabel' => 'pedidos']) }}
            @endif
        </div>
    </section>
</x-landing.layout>
