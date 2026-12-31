@use('App\Models\Order')
@use('App\Support\Currency')

<x-landing.layout
    :title="'Pedido '.$order->number.' — Miga & Cacao'"
    robots="noindex, nofollow"
    :store-address="$storeAddress"
>
    <section class="relative overflow-hidden bg-cream pb-12 pt-28 lg:pb-16 lg:pt-36">
        <div class="pointer-events-none absolute -right-24 top-24 h-96 w-96 rounded-full bg-gold/15 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-5xl px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                <div data-reveal class="max-w-2xl">
                    <p class="eyebrow text-cacao">Pedido registrado</p>
                    <h1 class="mt-4 font-display text-4xl font-semibold leading-tight text-espresso sm:text-5xl">
                        ¡Gracias por tu pedido!
                    </h1>
                    <span class="mt-5 block h-px w-16 rounded-full bg-gold" aria-hidden="true"></span>
                    <p class="mt-4 text-base leading-relaxed text-chocolate/75 sm:text-lg">
                        Registramos el pedido
                        <span class="font-semibold text-espresso">{{ $order->number }}</span>.
                        Tu pedido quedó en estado
                        <span class="font-semibold text-espresso">{{ $order->statusLabel() }}</span>.
                        Te contactaremos para confirmar los detalles.
                    </p>
                </div>

                <div class="rounded-2xl border border-espresso/10 bg-ivory px-5 py-4 text-sm shadow-card">
                    <p class="text-[0.62rem] font-bold uppercase tracking-[0.2em] text-cacao">Estado del pedido</p>
                    <p class="mt-1.5 font-display text-xl font-semibold text-espresso">{{ $order->statusLabel() }}</p>
                    <p class="mt-1 text-xs text-chocolate/65">{{ $order->created_at?->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-ivory py-12 lg:py-16">
        <div class="mx-auto max-w-5xl space-y-8 px-5 sm:px-8 lg:px-10">
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
                    <h2 class="font-display text-xl font-semibold text-espresso">Datos de contacto</h2>
                    <dl class="mt-4 space-y-2 text-sm text-chocolate/80">
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Nombre:</dt>
                            <dd>{{ $order->customer_name }}</dd>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Correo:</dt>
                            <dd>{{ $order->customer_email }}</dd>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Teléfono:</dt>
                            <dd class="font-mono">{{ $order->customer_phone_prefix }}-{{ $order->customer_phone_number }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
                    <h2 class="font-display text-xl font-semibold text-espresso">Entrega</h2>
                    <dl class="mt-4 space-y-2 text-sm text-chocolate/80">
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Tipo:</dt>
                            <dd>{{ $order->deliveryTypeLabel() }}</dd>
                        </div>

                        @if ($order->delivery_type === Order::DELIVERY_COORDINATED)
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Dirección:</dt>
                                <dd>{{ $order->delivery_address }}</dd>
                            </div>
                            @if ($order->delivery_reference)
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Referencia:</dt>
                                    <dd>{{ $order->delivery_reference }}</dd>
                                </div>
                            @endif
                        @elseif (! empty($storeAddress['formatted']))
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Retiro en:</dt>
                                <dd>{{ $storeAddress['formatted'] }}</dd>
                            </div>
                        @endif

                        @if ($order->customer_notes)
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Notas:</dt>
                                <dd>{{ $order->customer_notes }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
                <div class="border-b border-espresso/10 px-6 py-5">
                    <h2 class="font-display text-xl font-semibold text-espresso">Productos</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-espresso/10 text-left text-sm">
                        <thead class="bg-cream/60 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-cacao">
                            <tr>
                                <th scope="col" class="px-6 py-3">Producto</th>
                                <th scope="col" class="px-6 py-3 text-center">Cantidad</th>
                                <th scope="col" class="px-6 py-3 text-right">Precio</th>
                                <th scope="col" class="px-6 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-espresso/5">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-espresso">{{ $item->name }}</p>
                                        <p class="mt-0.5 text-xs text-chocolate/60">
                                            {{ \App\Models\Product::TYPES[$item->type] ?? $item->type }}
                                            @if ($item->unit)
                                                · {{ $item->unit }}
                                            @endif
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-center">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 text-right">{{ $item->formattedPriceUsd() }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <p class="font-semibold text-espresso">{{ $item->formattedSubtotalUsd() }}</p>
                                        @if ($bsSubtotal = $item->formattedSubtotalBs())
                                            <p class="mt-0.5 text-xs text-chocolate/60">{{ $bsSubtotal }}</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-espresso/10 bg-cream/40 px-6 py-5">
                    <div class="ml-auto max-w-xs space-y-2 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-chocolate/75">Subtotal</span>
                            <span class="font-semibold text-espresso">{{ Currency::usd((float) $order->subtotal_usd) }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-t border-espresso/10 pt-2">
                            <span class="font-bold uppercase tracking-[0.16em] text-cacao">Total</span>
                            <span class="text-right">
                                <span class="block font-display text-2xl font-semibold text-espresso">{{ $order->formattedTotalUsd() }}</span>
                                @if ($bsTotal = $order->formattedTotalBs())
                                    <span class="mt-0.5 block text-sm font-semibold text-chocolate/70">{{ $bsTotal }}</span>
                                @endif
                            </span>
                        </div>
                        @if ($rate = $order->formattedExchangeRate())
                            <p class="text-xs leading-relaxed text-chocolate/60">
                                Tasa BCV guardada al momento del pedido:
                                <span class="font-semibold text-cacao">{{ $rate }} por USD</span>.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            @if ($payment)
                <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="font-display text-xl font-semibold text-espresso">Pago registrado</h2>
                            <p class="mt-1 text-sm text-chocolate/70">
                                {{ $payment->label ?: $payment->typeLabel() }}
                            </p>
                        </div>
                        <x-payment-status-badge :status="$payment->status" :label="$payment->statusLabel()" />
                    </div>

                    <x-payment-details :payment="$payment" class="mt-5" />

                    @if ($proofUrl = $payment->proofUrl())
                        <div class="mt-4 flex flex-wrap items-center gap-4">
                            <a
                                href="{{ $proofUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel"
                            >
                                Ver comprobante enviado
                            </a>

                            <a
                                href="{{ $payment->proofUrl(download: true) }}"
                                class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel"
                            >
                                Descargar comprobante
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a href="{{ route('account.orders.index') }}" class="btn-brand">
                    Ver mis pedidos
                </a>
                <a href="{{ route('catalog.index') }}" class="btn-outline-brand">
                    Seguir comprando
                </a>
                <a
                    href="https://wa.me/584129918810?text={{ urlencode('Hola, quiero consultar sobre mi pedido '.$order->number) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-outline-brand"
                >
                    Consultar por WhatsApp
                </a>
            </div>
        </div>
    </section>
</x-landing.layout>
