@php
    $brandLogo = asset('images/brand/' . rawurlencode('logotipo oficial para Miga & Cacao.png'));
    $currentUser = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — {{ config('app.name', 'Miga & Cacao') }}</title>

    <link rel="icon" type="image/png" href="{{ $brandLogo }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700,800|lato:300,400,700,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="bg-cream font-body text-espresso antialiased" x-data="{ sidebarOpen: false }">
    <a href="#admin-content" class="sr-only z-[60] rounded-full bg-espresso px-5 py-3 text-sm font-bold text-cream focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Saltar al contenido
    </a>

    <div class="min-h-screen lg:flex">
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-espresso/60 backdrop-blur-sm lg:hidden"
            aria-hidden="true"
        ></div>

        <aside
            x-cloak
            class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col bg-espresso text-cream transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            aria-label="Menú administrativo"
        >
            <div class="flex items-center justify-between gap-3 border-b border-cream/10 px-6 py-5">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex" aria-label="Miga & Cacao — Panel administrativo">
                    <img
                        src="{{ $brandLogo }}"
                        alt="Miga & Cacao — Ingredientes para crear, sabores para disfrutar"
                        width="1536"
                        height="1024"
                        class="h-16 w-auto"
                    >
                </a>

                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-cream/20 text-cream transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold lg:hidden"
                    @click="sidebarOpen = false"
                    aria-label="Cerrar menú"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-6" aria-label="Navegación administrativa">
                <p class="px-3 text-[0.65rem] font-bold uppercase tracking-[0.24em] text-gold/80">Administración</p>

                <div class="mt-3 space-y-1">
                    @can('dashboard.view')
                        <a
                            href="{{ route('admin.dashboard') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.dashboard'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.dashboard'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5h5.25v6H3.75v-6Zm0-9h5.25v6H3.75v-6Zm7.5 9h7.5v6h-7.5v-6Zm0-9h7.5v6h-7.5v-6Z" />
                            </svg>
                            Panel
                        </a>
                    @endcan

                    @can('categories.view')
                        <a
                            href="{{ route('admin.categories.index') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.categories.*'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.categories.*'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            Categorías
                        </a>
                    @endcan

                    @can('products.view')
                        <a
                            href="{{ route('admin.products.index') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.products.*'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.products.*'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                            Productos
                        </a>
                    @endcan

                    @can('roles.view')
                        <a
                            href="{{ route('admin.roles.index') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.roles.*'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.roles.*'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                            Roles
                        </a>
                    @endcan

                    @can('permissions.view')
                        <a
                            href="{{ route('admin.permissions.index') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.permissions.*'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.permissions.*'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                            Permisos
                        </a>
                    @endcan

                    @can('users.view')
                        <a
                            href="{{ route('admin.users.index') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.users.*'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.users.*'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                            </svg>
                            Usuarios
                        </a>
                    @endcan
                </div>

                @can('orders.view')
                    <p class="mt-8 px-3 text-[0.65rem] font-bold uppercase tracking-[0.24em] text-gold/80">Ventas</p>

                    <div class="mt-3 space-y-1">
                        <a
                            href="{{ route('admin.orders.index') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.orders.*'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.orders.*'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                            Pedidos

                            @php
                                $pendingOrdersCount = \App\Models\Order::query()
                                    ->whereIn('status', [
                                        \App\Models\Order::STATUS_PENDING,
                                        \App\Models\Order::STATUS_PAYMENT_REVIEW,
                                        \App\Models\Order::STATUS_PAYMENT_REJECTED,
                                    ])
                                    ->count();
                            @endphp

                            @if ($pendingOrdersCount > 0)
                                <span class="ms-auto inline-flex min-w-6 items-center justify-center rounded-full bg-caramel px-1.5 py-0.5 text-[0.65rem] font-bold text-espresso">
                                    {{ $pendingOrdersCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                @endcan

                <p class="mt-8 px-3 text-[0.65rem] font-bold uppercase tracking-[0.24em] text-gold/80">Sitio</p>

                <div class="mt-3 space-y-1">
                    @can('settings.view')
                        <a
                            href="{{ route('admin.settings.edit') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.settings.*'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.settings.*'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 0 0-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 0 0-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 0 0-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 0 0-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 0 0 1.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            Configuración
                        </a>
                    @endcan

                    @can('payments.view')
                        <a
                            href="{{ route('admin.payments.index') }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-cream/10 text-cream' => request()->routeIs('admin.payments.*'),
                                'text-cream/70 hover:bg-cream/5 hover:text-cream' => ! request()->routeIs('admin.payments.*'),
                            ])
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                            </svg>
                            Pagos
                        </a>
                    @endcan

                    <a
                        href="{{ url('/') }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-cream/70 transition hover:bg-cream/5 hover:text-cream"
                    >
                        <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3 7.5 7.03 7.5 12s2.015 9 4.5 9Zm-9-9h18" />
                        </svg>
                        Ver sitio
                    </a>

                    @if (Route::has('profile.show'))
                        <a
                            href="{{ route('profile.show') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-cream/70 transition hover:bg-cream/5 hover:text-cream"
                        >
                            <svg class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            Mi perfil
                        </a>
                    @endif
                </div>
            </nav>

            <div class="border-t border-cream/10 p-4">
                <div class="rounded-2xl bg-cream/5 p-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold text-xs font-bold uppercase text-espresso">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($currentUser->name, 0, 2)) }}
                        </span>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-cream">{{ $currentUser->name }}</p>
                            <p class="truncate text-xs text-cream/60">{{ $currentUser->email }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf

                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-full border border-cream/20 px-4 py-2 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cream/80 transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-espresso/10 bg-cream/95 backdrop-blur-md">
                <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-espresso/15 text-espresso transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel lg:hidden"
                            @click="sidebarOpen = true"
                            aria-label="Abrir menú"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                            </svg>
                        </button>

                        <span class="font-display text-lg font-semibold text-espresso sm:text-xl">Administración</span>
                    </div>

                    <a
                        href="{{ url('/') }}"
                        class="hidden items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao transition hover:text-caramel focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel sm:inline-flex"
                    >
                        Ver sitio
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </header>

            <main id="admin-content" class="flex-1 px-4 py-8 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div role="status" class="mb-6 rounded-2xl border border-cacao/20 bg-cacao/10 px-5 py-4 text-sm font-medium text-cacao">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')

    @livewireScripts
</body>
</html>
