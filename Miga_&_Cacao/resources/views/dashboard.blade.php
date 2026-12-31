@use('App\Models\Order')

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[0.68rem] font-bold uppercase tracking-[0.24em] text-cacao">Mi cuenta</p>
                <h2 class="mt-2 font-display font-semibold text-2xl text-espresso leading-tight">
                    Hola, {{ auth()->user()->name }}
                </h2>
            </div>

            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao transition hover:text-caramel">
                Explorar catálogo
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Mis pedidos</p>
                            <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $ordersCount }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cream text-cacao">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                            </svg>
                        </span>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-chocolate/75">
                        Sigue el estado de tus compras y revisa tus pedidos anteriores.
                    </p>

                    <a href="{{ route('account.orders.index') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                        Ver mis pedidos
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </article>

                <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Direcciones de entrega</p>
                            <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $addressesCount }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cream text-cacao">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                        </span>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-chocolate/75">
                        Guarda tus direcciones para agilizar tus próximos pedidos con delivery.
                    </p>

                    <a href="{{ route('profile.show') }}#direcciones" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                        Administrar direcciones
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </article>

                <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Datos de la cuenta</p>
                            <p class="mt-2 break-all font-display text-xl font-semibold text-espresso">{{ auth()->user()->email }}</p>
                        </div>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cream text-cacao">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </span>
                    </div>

                    @php
                        $phone = auth()->user()->phone;
                    @endphp

                    <p class="mt-4 text-sm leading-relaxed text-chocolate/75">
                        @if ($phone)
                            Teléfono registrado: <span class="font-semibold text-cacao">{{ $phone->formatted_number }}</span>
                        @else
                            Aún no tienes un teléfono de contacto registrado.
                        @endif
                    </p>

                    <a href="{{ route('profile.show') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                        Editar mi perfil
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </article>
            </div>

            @if ($storeAddress['formatted'])
                <div class="rounded-2xl border border-gold/40 bg-gold/10 px-5 py-4 text-sm leading-relaxed text-chocolate">
                    <span class="font-semibold text-cacao">Retiro en tienda:</span>
                    {{ $storeAddress['formatted'] }}
                    @if ($storeAddress['reference'])
                        <span class="block text-xs text-chocolate/70">{{ $storeAddress['reference'] }}</span>
                    @endif
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-espresso/10 px-6 py-5">
                    <h3 class="font-display text-xl font-semibold text-espresso">Pedidos recientes</h3>

                    <a href="{{ route('account.orders.index') }}" class="text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                        Ver todos
                    </a>
                </div>

                @if ($recentOrders->isEmpty())
                    <p class="px-6 py-10 text-center text-sm text-chocolate/70">
                        Aún no tienes pedidos. Explora el catálogo y realiza tu primera compra.
                    </p>
                @else
                    <ul class="divide-y divide-espresso/5">
                        @foreach ($recentOrders as $order)
                            <li class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('orders.confirmation', ['order' => $order]) }}" class="font-semibold text-espresso underline decoration-caramel/60 decoration-2 underline-offset-4 transition hover:text-cacao">
                                            {{ $order->number }}
                                        </a>
                                        <x-order-status-badge :status="$order->status" :label="$order->statusLabel()" />
                                    </div>
                                    <p class="mt-1 text-xs text-chocolate/60">
                                        {{ $order->created_at?->format('d/m/Y H:i') }}
                                        · {{ $order->items_count }} {{ $order->items_count === 1 ? 'producto' : 'productos' }}
                                        · {{ $order->deliveryTypeLabel() }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-4 sm:justify-end">
                                    <span class="font-display text-lg font-semibold text-espresso">{{ $order->formattedTotalUsd() }}</span>
                                    <a href="{{ route('orders.confirmation', ['order' => $order]) }}" class="text-[0.65rem] font-bold uppercase tracking-[0.16em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                                        Ver detalle
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            @can('dashboard.view')
                <div class="rounded-2xl bg-espresso p-8 text-cream shadow-soft">
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.24em] text-gold">Administración</p>
                    <h3 class="mt-3 font-display text-2xl font-semibold leading-tight">Tienes acceso al panel administrativo</h3>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-cream/75">
                        Gestiona pedidos, usuarios, catálogo y configuración de la tienda desde un solo lugar.
                    </p>
                    <a href="{{ route('admin.dashboard') }}" class="mt-5 inline-flex items-center justify-center rounded-full bg-gold px-6 py-3 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-espresso transition hover:bg-cream">
                        Ir al panel administrativo
                    </a>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
