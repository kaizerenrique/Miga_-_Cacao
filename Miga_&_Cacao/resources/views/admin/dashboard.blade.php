<x-admin-layout title="Panel administrativo">
    <x-admin.page-header
        eyebrow="Resumen"
        title="Panel administrativo"
        description="Gestiona el acceso y los módulos de administración de Miga & Cacao."
    />

    <div class="grid gap-5 sm:grid-cols-3">
        <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
            <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Pedidos totales</p>
            <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $ordersCount }}</p>
            <p class="mt-3 text-sm leading-relaxed text-chocolate/75">
                Pedidos registrados desde la tienda en línea.
            </p>
            @can('orders.view')
                <a href="{{ route('admin.orders.index') }}" class="mt-4 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                    Gestionar pedidos
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endcan
        </article>

        <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
            <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Pendientes de verificación</p>
            <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $pendingOrdersCount }}</p>
            <p class="mt-3 text-sm leading-relaxed text-chocolate/75">
                Pedidos en revisión de pago o con pago rechazado por atender.
            </p>
            @can('orders.view')
                <a href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_PAYMENT_REVIEW]) }}" class="mt-4 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                    Revisar pagos
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endcan
        </article>

        <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
            <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Ventas del mes</p>
            <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ \App\Support\Currency::usd($monthSalesUsd) }}</p>
            <p class="mt-3 text-sm leading-relaxed text-chocolate/75">
                {{ $monthOrdersCount }} {{ $monthOrdersCount === 1 ? 'pedido registrado' : 'pedidos registrados' }} este mes.
                Solo incluye pedidos pagados en adelante.
            </p>
        </article>
    </div>

    @can('orders.view')
        <div class="mt-8 overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-espresso/10 px-6 py-4">
                <h3 class="font-display text-xl font-semibold text-espresso">Pedidos recientes</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                    Ver todos
                </a>
            </div>

            @if ($recentOrders->isEmpty())
                <p class="px-6 py-8 text-center text-sm text-chocolate/70">Aún no hay pedidos registrados.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-espresso/10 text-left text-sm">
                        <thead class="bg-cream/60 text-[0.65rem] font-bold uppercase tracking-[0.16em] text-cacao">
                            <tr>
                                <th scope="col" class="px-6 py-3">Pedido</th>
                                <th scope="col" class="px-6 py-3">Cliente</th>
                                <th scope="col" class="px-6 py-3 text-right">Total</th>
                                <th scope="col" class="px-6 py-3">Estado</th>
                                <th scope="col" class="px-6 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-espresso/5">
                            @foreach ($recentOrders as $order)
                                <tr class="align-top transition hover:bg-cream/40">
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-espresso underline decoration-caramel/60 decoration-2 underline-offset-4 hover:text-cacao">
                                            {{ $order->number }}
                                        </a>
                                        <p class="mt-1 text-xs text-chocolate/60">{{ $order->created_at?->format('d/m/Y H:i') }}</p>
                                    </td>
                                    <td class="px-6 py-3">
                                        <p class="font-medium text-espresso">{{ $order->customer_name }}</p>
                                        <p class="mt-0.5 text-xs text-chocolate/60">{{ $order->customer_email }}</p>
                                    </td>
                                    <td class="px-6 py-3 text-right font-semibold text-espresso whitespace-nowrap">
                                        {{ $order->formattedTotalUsd() }}
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <x-order-status-badge :status="$order->status" :label="$order->statusLabel()" />
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <x-admin.button-link variant="secondary" :href="route('admin.orders.show', $order)">Ver</x-admin.button-link>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endcan

    <h3 class="mt-10 font-display text-xl font-semibold text-espresso">Accesos y catálogo</h3>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Roles</p>
                    <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $rolesCount }}</p>
                </div>

                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </span>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-chocolate/75">
                Perfiles disponibles para asignar permisos a los usuarios.
            </p>

            @can('roles.view')
                <a href="{{ route('admin.roles.index') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                    Gestionar roles
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endcan
        </article>

        <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Permisos</p>
                    <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $permissionsCount }}</p>
                </div>

                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </span>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-chocolate/75">
                Acciones específicas registradas para controlar el acceso.
            </p>

            @can('permissions.view')
                <a href="{{ route('admin.permissions.index') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                    Gestionar permisos
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endcan
        </article>

        <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Usuarios</p>
                    <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $usersCount }}</p>
                </div>

                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-chocolate/75">
                Cuentas registradas en la plataforma y sus roles asignados.
            </p>

            @can('users.view')
                <a href="{{ route('admin.users.index') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                    Gestionar usuarios
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endcan
        </article>

        <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Categorías</p>
                    <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $categoriesCount }}</p>
                </div>

                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                    </svg>
                </span>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-chocolate/75">
                Categorías activas para organizar el catálogo de la tienda.
            </p>

            @can('categories.view')
                <a href="{{ route('admin.categories.index') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                    Gestionar categorías
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endcan
        </article>

        <article class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Productos</p>
                    <p class="mt-2 font-display text-4xl font-semibold text-espresso">{{ $productsCount }}</p>
                </div>

                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                </span>
            </div>

            <p class="mt-4 text-sm leading-relaxed text-chocolate/75">
                Productos cargados en el catálogo con su precio y categoría.
            </p>

            @can('products.view')
                <a href="{{ route('admin.products.index') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao transition hover:text-caramel">
                    Gestionar productos
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endcan
        </article>
    </div>

    <div class="mt-8 overflow-hidden rounded-3xl bg-espresso p-8 text-cream shadow-soft sm:p-10">
        <p class="text-[0.68rem] font-bold uppercase tracking-[0.24em] text-gold">Control de acceso</p>
        <h3 class="mt-3 font-display text-2xl font-semibold leading-tight sm:text-3xl">
            Hola, {{ auth()->user()->name }}.
        </h3>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-cream/75 sm:text-base">
            Desde este panel puedes administrar usuarios, crear roles, asignarles permisos y mantener ordenado el acceso a cada módulo administrativo de la plataforma.
        </p>

        @if (! auth()->user()->can('roles.view') && ! auth()->user()->can('permissions.view') && ! auth()->user()->can('users.view'))
            <p class="mt-5 rounded-2xl border border-cream/15 bg-cream/5 px-5 py-4 text-sm text-cream/80">
                Tu rol todavía no tiene permisos para gestionar módulos adicionales. Contacta a un administrador si necesitas más acceso.
            </p>
        @endif
    </div>
</x-admin-layout>
