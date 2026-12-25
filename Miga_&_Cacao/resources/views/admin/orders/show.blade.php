@use('App\Models\Order')
@use('App\Models\OrderPayment')

@php
    $paymentStatuses = OrderPayment::STATUSES;
@endphp

<x-admin-layout :title="'Pedido '.$order->number">
    <x-admin.page-header
        eyebrow="Ventas"
        :title="'Pedido '.$order->number"
        :description="'Registrado el '.$order->created_at?->format('d/m/Y H:i')"
    >
        <x-slot name="actions">
            <x-order-status-badge :status="$order->status" :label="$order->statusLabel()" />

            <x-admin.button-link variant="secondary" :href="route('admin.orders.index')">
                Volver a pedidos
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    <div class="grid gap-6 xl:grid-cols-[1.6fr_.9fr] xl:items-start">
        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
                <div class="border-b border-espresso/10 px-6 py-5">
                    <h3 class="font-display text-xl font-semibold text-espresso">Productos del pedido</h3>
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
                                        @if ($item->product)
                                            <a href="{{ route('products.show', $item->product) }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex text-[0.65rem] font-semibold uppercase tracking-widest text-cacao underline decoration-caramel decoration-2 underline-offset-4 hover:text-caramel">
                                                Ver producto
                                            </a>
                                        @endif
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
                            <span class="font-semibold text-espresso">{{ $order->formattedTotalUsd() }}</span>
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
                                Tasa BCV guardada:
                                <span class="font-semibold text-cacao">{{ $rate }} por USD</span>.
                            </p>
                        @endif
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
                <h3 class="font-display text-xl font-semibold text-espresso">Pagos</h3>
                <span class="mt-3 block h-px w-12 rounded-full bg-gold" aria-hidden="true"></span>

                @forelse ($order->payments as $payment)
                    <div wire:key="admin-payment-{{ $payment->id }}" class="mt-6 rounded-2xl border border-espresso/10 bg-cream/30 p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="font-medium text-espresso">{{ $payment->label ?: $payment->typeLabel() }}</p>
                                <p class="mt-0.5 text-xs text-chocolate/60">{{ $payment->typeLabel() }}</p>
                            </div>

                            <x-payment-status-badge :status="$payment->status" :label="$payment->statusLabel()" />
                        </div>

                        <x-payment-details :payment="$payment" class="mt-5" />

                        <div class="mt-4 space-y-1.5 border-t border-espresso/10 pt-4 text-xs text-chocolate/70">
                            @if ($payment->verified_at)
                                <p>
                                    Verificado el <span class="font-semibold text-cacao">{{ $payment->verified_at->format('d/m/Y H:i') }}</span>
                                    @if ($payment->verifiedBy)
                                        por <span class="font-semibold text-cacao">{{ $payment->verifiedBy->name }}</span>
                                    @endif
                                </p>
                            @endif

                            @if ($payment->review_notes)
                                <p>
                                    <span class="font-semibold text-cacao">Nota de verificación:</span>
                                    {{ $payment->review_notes }}
                                </p>
                            @endif

                            @if ($proofUrl = $payment->proofUrl())
                                <div class="flex flex-wrap items-center gap-4">
                                    <a
                                        href="{{ $proofUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex text-[0.65rem] font-bold uppercase tracking-[0.16em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel"
                                    >
                                        Ver comprobante
                                    </a>

                                    <a
                                        href="{{ $payment->proofUrl(download: true) }}"
                                        class="inline-flex text-[0.65rem] font-bold uppercase tracking-[0.16em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel"
                                    >
                                        Descargar
                                    </a>
                                </div>
                            @endif
                        </div>

                        @can('orders.payments')
                            @if ($order->isCancelled())
                                <p class="mt-4 rounded-xl border border-espresso/10 bg-ivory px-4 py-3 text-xs text-chocolate/70">
                                    El pedido está cancelado; el pago no puede verificarse ni modificarse.
                                </p>
                            @else
                                <div class="mt-5 grid gap-4 border-t border-espresso/10 pt-5 sm:grid-cols-2">
                                    @if ($payment->status !== OrderPayment::STATUS_APPROVED)
                                        <form method="POST" action="{{ route('admin.orders.payments.approve', [$order, $payment]) }}" class="space-y-3">
                                            @csrf
                                            @method('PUT')

                                            <label for="approve-notes-{{ $payment->id }}" class="block text-[0.62rem] font-bold uppercase tracking-[0.16em] text-cacao">
                                                Nota de aprobación (opcional)
                                            </label>
                                            <input
                                                id="approve-notes-{{ $payment->id }}"
                                                type="text"
                                                name="review_notes"
                                                maxlength="1000"
                                                value="{{ old('review_notes') }}"
                                                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso focus:border-caramel focus:ring-caramel"
                                                placeholder="Ej. Referencia verificada"
                                            >
                                            <x-button class="w-full">Aprobar pago</x-button>
                                        </form>
                                    @endif

                                    @if ($payment->status !== OrderPayment::STATUS_REJECTED)
                                        <form
                                            method="POST"
                                            action="{{ route('admin.orders.payments.reject', [$order, $payment]) }}"
                                            class="space-y-3"
                                            onsubmit="return confirm('¿Rechazar este pago? El pedido quedará marcado como pago rechazado.');"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <label for="reject-notes-{{ $payment->id }}" class="block text-[0.62rem] font-bold uppercase tracking-[0.16em] text-cacao">
                                                Motivo del rechazo (opcional)
                                            </label>
                                            <input
                                                id="reject-notes-{{ $payment->id }}"
                                                type="text"
                                                name="review_notes"
                                                maxlength="1000"
                                                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso focus:border-caramel focus:ring-caramel"
                                                placeholder="Ej. La referencia no coincide"
                                            >
                                            <x-danger-button class="w-full">Rechazar pago</x-danger-button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        @else
                            <p class="mt-4 border-t border-espresso/10 pt-4 text-xs text-chocolate/60">
                                Solo un administrador puede verificar o rechazar pagos.
                            </p>
                        @endcan
                    </div>
                @empty
                    <p class="mt-6 rounded-xl border border-dashed border-espresso/15 bg-cream/40 px-5 py-8 text-center text-sm text-chocolate/70">
                        Este pedido no tiene pagos registrados.
                    </p>
                @endforelse
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
                <h3 class="font-display text-xl font-semibold text-espresso">Cliente</h3>
                <dl class="mt-4 space-y-2 text-sm text-chocolate/80">
                    <div class="flex flex-wrap gap-1">
                        <dt class="font-semibold text-cacao">Nombre:</dt>
                        <dd>{{ $order->customer_name }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <dt class="font-semibold text-cacao">Correo:</dt>
                        <dd><a href="mailto:{{ $order->customer_email }}" class="underline decoration-caramel/60 decoration-2 underline-offset-4 hover:text-cacao">{{ $order->customer_email }}</a></dd>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <dt class="font-semibold text-cacao">Teléfono:</dt>
                        <dd class="font-mono">{{ $order->customer_phone_prefix }}-{{ $order->customer_phone_number }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <dt class="font-semibold text-cacao">Cuenta:</dt>
                        <dd>
                            @if ($order->user)
                                {{ $order->user->name }}
                                @can('users.edit')
                                    <a href="{{ route('admin.users.edit', $order->user) }}" class="ms-1 text-[0.65rem] font-semibold uppercase tracking-widest text-cacao underline decoration-caramel decoration-2 underline-offset-4 hover:text-caramel">
                                        Ver usuario
                                    </a>
                                @endcan
                            @else
                                Sin cuenta asociada
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
                <h3 class="font-display text-xl font-semibold text-espresso">Entrega</h3>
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
                        <div class="border-t border-espresso/10 pt-2">
                            <dt class="font-semibold text-cacao">Notas del cliente:</dt>
                            <dd class="mt-1">{{ $order->customer_notes }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
                <h3 class="font-display text-xl font-semibold text-espresso">Gestión del pedido</h3>
                <span class="mt-3 block h-px w-12 rounded-full bg-gold" aria-hidden="true"></span>

                @if ($order->isCancelled())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs leading-relaxed text-red-700">
                        Pedido cancelado el {{ $order->cancelled_at?->format('d/m/Y H:i') ?? '—' }}.
                        @if ($order->stock_restored_at)
                            Stock restaurado el {{ $order->stock_restored_at->format('d/m/Y H:i') }}.
                        @endif
                        No puede cambiar de estado.
                    </div>
                @endif

                @can('orders.edit')
                    <form
                        method="POST"
                        action="{{ route('admin.orders.status.update', $order) }}"
                        class="mt-5 space-y-4"
                        x-data="{ cancelled: {{ $order->isCancelled() ? 'true' : 'false' }} }"
                        @submit="if (! cancelled && $event.target.status.value === 'cancelado' && ! window.confirm('¿Cancelar este pedido? Se restaurará el stock reservado de los insumos.')) { $event.preventDefault(); }"
                    >
                        @csrf
                        @method('PUT')

                        @if ($order->isCancelled())
                            <input type="hidden" name="status" value="{{ $order->status }}">
                        @endif

                        <div>
                            <x-label for="order-status-select" value="Estado del pedido" />
                            <select
                                id="order-status-select"
                                @if (! $order->isCancelled()) name="status" @endif
                                @disabled($order->isCancelled())
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel disabled:bg-cream/60"
                                required
                            >
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error for="status" class="mt-2" />
                            @if (! $order->isCancelled())
                                <p class="mt-2 text-xs leading-relaxed text-chocolate/65">
                                    Al pasar a «Cancelado» se restaurará el stock reservado automáticamente.
                                    Un pedido cancelado no puede volver a otro estado.
                                </p>
                            @endif
                        </div>

                        <div>
                            <x-label for="order-admin-notes" value="Notas internas (opcional)" />
                            <textarea
                                id="order-admin-notes"
                                name="admin_notes"
                                rows="3"
                                maxlength="2000"
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                                placeholder="Solo visibles para el equipo administrativo"
                            >{{ old('admin_notes', $order->admin_notes) }}</textarea>
                            <x-input-error for="admin_notes" class="mt-2" />
                        </div>

                        <x-button class="w-full">Guardar cambios</x-button>
                    </form>
                @else
                    <div class="mt-4 space-y-2 text-sm text-chocolate/80">
                        <p><span class="font-semibold text-cacao">Estado actual:</span> {{ $order->statusLabel() }}</p>
                        @if ($order->admin_notes)
                            <p><span class="font-semibold text-cacao">Notas internas:</span> {{ $order->admin_notes }}</p>
                        @endif
                        <p class="text-xs text-chocolate/60">No tienes permiso para cambiar el estado de este pedido.</p>
                    </div>
                @endcan
            </section>
        </div>
    </div>
</x-admin-layout>
