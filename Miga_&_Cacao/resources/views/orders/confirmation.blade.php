@use('App\Models\Order')
@use('App\Models\PaymentMethod')
@use('App\Support\Currency')
@use('App\Support\PaymentMethods')

@php
    $bankName = function (?string $code): string {
        if (blank($code)) {
            return 'Sin banco';
        }

        return app(\Kaizerenrique\Venezuelageo\Venezuelageo::class)->banco($code)?->nombre ?? $code;
    };
@endphp

<x-landing.layout :title="'Pedido '.$order->number.' — Miga & Cacao'" :store-address="$storeAddress">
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
                @php
                    $documentLabel = PaymentMethods::documentTypeLabel((string) $payment->detail('document_type', ''));
                @endphp

                <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="font-display text-xl font-semibold text-espresso">Pago registrado</h2>
                            <p class="mt-1 text-sm text-chocolate/70">
                                {{ $payment->label ?: $payment->typeLabel() }}
                            </p>
                        </div>
                        <span class="rounded-full bg-gold/25 px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.14em] text-chocolate">
                            {{ $payment->statusLabel() }}
                        </span>
                    </div>

                    <dl class="mt-5 grid gap-3 text-sm text-chocolate/80 sm:grid-cols-2">
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Referencia:</dt>
                            <dd class="font-mono">{{ $payment->reference ?: '—' }}</dd>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Monto:</dt>
                            <dd>
                                {{ Currency::usd((float) $payment->amount_usd) }}
                                @if ($payment->amount_bs !== null)
                                    <span class="block text-xs text-chocolate/65">{{ Currency::bolivars((float) $payment->amount_bs) }}</span>
                                @endif
                            </dd>
                        </div>

                        @if ($payment->type === PaymentMethod::TYPE_PAGO_MOVIL)
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Banco:</dt>
                                <dd>{{ $bankName($payment->detail('bank_code')) }}</dd>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Teléfono:</dt>
                                <dd class="font-mono">{{ $payment->detail('phone_prefix') }}-{{ $payment->detail('phone_number') }}</dd>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Documento:</dt>
                                <dd>{{ $documentLabel }} {{ $payment->detail('document_number') }}</dd>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Titular:</dt>
                                <dd>{{ $payment->detail('holder_name') }}</dd>
                            </div>
                        @elseif ($payment->type === PaymentMethod::TYPE_TRANSFER)
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Banco:</dt>
                                <dd>{{ $bankName($payment->detail('bank_code')) }}</dd>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Cuenta:</dt>
                                <dd class="font-mono">{{ $payment->detail('account_number') }}</dd>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Documento:</dt>
                                <dd>{{ $documentLabel }} {{ $payment->detail('document_number') }}</dd>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Titular:</dt>
                                <dd>{{ $payment->detail('holder_name') }}</dd>
                            </div>
                        @elseif ($payment->type === PaymentMethod::TYPE_PAYPAL)
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Correo de PayPal:</dt>
                                <dd>{{ $payment->detail('email') }}</dd>
                            </div>
                        @elseif ($payment->type === PaymentMethod::TYPE_BINANCE)
                            <div class="flex flex-wrap gap-1">
                                <dt class="font-semibold text-cacao">Pay ID / correo:</dt>
                                <dd>{{ $payment->detail('pay_id') }}</dd>
                            </div>
                            @if ($payment->detail('recipient_name'))
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Destinatario:</dt>
                                    <dd>{{ $payment->detail('recipient_name') }}</dd>
                                </div>
                            @endif
                        @endif
                    </dl>

                    @if ($payment->detail('instructions'))
                        <p class="mt-4 border-t border-espresso/10 pt-4 text-xs leading-relaxed text-chocolate/75">
                            {{ $payment->detail('instructions') }}
                        </p>
                    @endif

                    @if ($proofUrl = $payment->proofUrl())
                        <a
                            href="{{ $proofUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-4 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel"
                        >
                            Ver comprobante enviado
                        </a>
                    @endif
                </div>
            @endif

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a href="{{ route('catalog.index') }}" class="btn-brand">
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
