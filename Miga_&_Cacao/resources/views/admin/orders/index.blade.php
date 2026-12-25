@use('App\Models\Order')
@php
    $hasFilters = $search !== '' || $statusFilter !== '' || $paymentTypeFilter !== '' || $from || $to;
@endphp

<x-admin-layout title="Pedidos">
    <x-admin.page-header
        eyebrow="Ventas"
        title="Pedidos"
        description="Gestiona los pedidos, verifica pagos y controla la preparación y entrega."
    />

    <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-6 grid gap-3 rounded-2xl border border-espresso/10 bg-ivory p-4 shadow-card sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
        <div class="lg:col-span-2">
            <label for="order-search" class="mb-1 block text-[0.62rem] font-bold uppercase tracking-[0.16em] text-cacao">Buscar</label>
            <input
                id="order-search"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Número, cliente, correo o teléfono..."
                class="block w-full rounded-full border-cacao/30 bg-cream/30 px-4 py-2 text-sm text-espresso placeholder:text-chocolate/50 focus:border-caramel focus:ring-caramel"
            >
        </div>

        <div>
            <label for="order-status" class="mb-1 block text-[0.62rem] font-bold uppercase tracking-[0.16em] text-cacao">Estado</label>
            <select
                id="order-status"
                name="status"
                class="block w-full rounded-full border-cacao/30 bg-cream/30 px-4 py-2 text-sm text-espresso focus:border-caramel focus:ring-caramel"
            >
                <option value="">Todos</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($statusFilter === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="order-payment-type" class="mb-1 block text-[0.62rem] font-bold uppercase tracking-[0.16em] text-cacao">Método de pago</label>
            <select
                id="order-payment-type"
                name="payment_type"
                class="block w-full rounded-full border-cacao/30 bg-cream/30 px-4 py-2 text-sm text-espresso focus:border-caramel focus:ring-caramel"
            >
                <option value="">Todos</option>
                @foreach ($paymentTypes as $value => $label)
                    <option value="{{ $value }}" @selected($paymentTypeFilter === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-2 lg:col-span-2">
            <div>
                <label for="order-from" class="mb-1 block text-[0.62rem] font-bold uppercase tracking-[0.16em] text-cacao">Desde</label>
                <input
                    id="order-from"
                    type="date"
                    name="from"
                    value="{{ $from }}"
                    class="block w-full rounded-full border-cacao/30 bg-cream/30 px-3 py-2 text-sm text-espresso focus:border-caramel focus:ring-caramel"
                >
            </div>
            <div>
                <label for="order-to" class="mb-1 block text-[0.62rem] font-bold uppercase tracking-[0.16em] text-cacao">Hasta</label>
                <input
                    id="order-to"
                    type="date"
                    name="to"
                    value="{{ $to }}"
                    class="block w-full rounded-full border-cacao/30 bg-cream/30 px-3 py-2 text-sm text-espresso focus:border-caramel focus:ring-caramel"
                >
            </div>
        </div>

        <div class="flex items-center gap-3 sm:col-span-2 lg:col-span-6">
            <x-button>Filtrar</x-button>

            @if ($hasFilters)
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold uppercase tracking-widest text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                    Limpiar filtros
                </a>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-espresso/10 text-left text-sm">
                <thead class="bg-cream/60 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">
                    <tr>
                        <th scope="col" class="px-6 py-4">Pedido</th>
                        <th scope="col" class="px-6 py-4">Cliente</th>
                        <th scope="col" class="px-6 py-4 text-center">Productos</th>
                        <th scope="col" class="px-6 py-4 text-right">Total</th>
                        <th scope="col" class="px-6 py-4">Pago</th>
                        <th scope="col" class="px-6 py-4">Estado</th>
                        <th scope="col" class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-espresso/5">
                    @forelse ($orders as $order)
                        @php
                            $payment = $order->latestPayment;
                        @endphp

                        <tr class="align-top transition hover:bg-cream/40">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-espresso underline decoration-caramel/60 decoration-2 underline-offset-4 transition hover:text-cacao">
                                    {{ $order->number }}
                                </a>
                                <p class="mt-1 text-xs text-chocolate/60">{{ $order->created_at?->format('d/m/Y H:i') }}</p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-espresso">{{ $order->customer_name }}</p>
                                <p class="mt-0.5 text-xs text-chocolate/65">{{ $order->customer_email }}</p>
                                <p class="mt-0.5 font-mono text-xs text-chocolate/60">
                                    {{ $order->customer_phone_prefix }}-{{ $order->customer_phone_number }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex min-w-8 items-center justify-center rounded-full bg-cream px-2.5 py-1 text-xs font-semibold text-cacao">
                                    {{ $order->items_count }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <span class="font-display text-lg font-semibold text-espresso">{{ $order->formattedTotalUsd() }}</span>
                                @if ($bsTotal = $order->formattedTotalBs())
                                    <p class="mt-0.5 text-xs font-semibold text-chocolate/60">{{ $bsTotal }}</p>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($payment)
                                    <p class="text-xs font-semibold text-espresso">{{ $payment->label ?: $payment->typeLabel() }}</p>
                                    <x-payment-status-badge :status="$payment->status" :label="$payment->statusLabel()" class="mt-1.5" />
                                @else
                                    <span class="text-xs text-chocolate/50">Sin pago</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-order-status-badge :status="$order->status" :label="$order->statusLabel()" />
                            </td>

                            <td class="px-6 py-4 text-right">
                                <x-admin.button-link variant="secondary" :href="route('admin.orders.show', $order)">
                                    Ver
                                </x-admin.button-link>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="font-display text-xl font-semibold text-espresso">
                                    {{ $hasFilters ? 'No encontramos pedidos con esos filtros.' : 'Aún no hay pedidos registrados.' }}
                                </p>
                                <p class="mt-1 text-sm text-chocolate/70">
                                    {{ $hasFilters ? 'Prueba con otro término o limpia los filtros.' : 'Los pedidos creados desde el checkout aparecerán aquí.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links('admin.partials.pagination') }}
    </div>
</x-admin-layout>
