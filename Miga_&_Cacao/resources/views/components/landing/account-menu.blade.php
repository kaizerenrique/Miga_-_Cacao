@php
    $user = auth()->user();
    $initials = $user
        ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 2))
        : null;
    $itemClass = 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-chocolate transition hover:bg-cream/70 hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel';
@endphp

<div
    class="relative"
    x-data="{ open: false }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
>
    <button
        type="button"
        @click="open = ! open"
        :aria-expanded="open.toString()"
        aria-haspopup="true"
        aria-controls="account-menu-panel"
        @class([
            'inline-flex h-11 items-center gap-2 rounded-full border border-espresso/15 px-2.5 text-espresso transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel sm:px-3',
            'border-caramel text-cacao' => $user,
        ])
    >
        @auth
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-espresso text-[0.62rem] font-bold uppercase text-cream">
                {{ $initials }}
            </span>
            <span class="hidden max-w-28 truncate text-xs font-semibold uppercase tracking-[0.12em] lg:inline">
                {{ $user->name }}
            </span>
        @else
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            <span class="hidden text-xs font-bold uppercase tracking-[0.16em] sm:inline">Acceder</span>
        @endauth

        <svg class="h-3.5 w-3.5 transition" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
    </button>

    <div
        id="account-menu-panel"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="absolute right-0 z-50 mt-3 w-72 overflow-hidden rounded-2xl border border-espresso/10 bg-ivory p-2 shadow-soft"
    >
        @auth
            <div class="border-b border-espresso/10 px-3 py-3">
                <p class="truncate text-sm font-semibold text-espresso">{{ $user->name }}</p>
                <p class="truncate text-xs text-chocolate/65">{{ $user->email }}</p>
            </div>

            <div class="mt-1 space-y-1">
                <a href="{{ route('dashboard') }}" class="{{ $itemClass }}">
                    <svg class="h-4 w-4 text-caramel" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12 12 3.75 21.75 12M4.5 10.5V20.25h15V10.5" />
                    </svg>
                    Mi panel
                </a>

                <a href="{{ route('account.orders.index') }}" class="{{ $itemClass }}">
                    <svg class="h-4 w-4 text-caramel" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                    Mis pedidos
                </a>

                @if (Route::has('profile.show'))
                    <a href="{{ route('profile.show') }}" class="{{ $itemClass }}">
                        <svg class="h-4 w-4 text-caramel" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Mi perfil
                    </a>
                @endif

                @can('dashboard.view')
                    <a href="{{ route('admin.dashboard') }}" class="{{ $itemClass }}">
                        <svg class="h-4 w-4 text-caramel" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5h5.25v6H3.75v-6Zm0-9h5.25v6H3.75v-6Zm7.5 9h7.5v6h-7.5v-6Zm0-9h7.5v6h-7.5v-6Z" />
                        </svg>
                        Administración
                    </a>
                @endcan
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-espresso/10 pt-1">
                @csrf

                <button type="submit" class="{{ $itemClass }} w-full">
                    <svg class="h-4 w-4 text-caramel" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3H9m9 0-3-3m3 3-3 3" />
                    </svg>
                    Cerrar sesión
                </button>
            </form>
        @else
            <div class="border-b border-espresso/10 px-3 py-3">
                <p class="text-[0.62rem] font-bold uppercase tracking-[0.2em] text-cacao">Tu cuenta</p>
                <p class="mt-1 text-xs leading-relaxed text-chocolate/70">
                    Inicia sesión para seguir tus pedidos o crea una cuenta nueva.
                </p>
            </div>

            <div class="mt-1 space-y-1">
                <a href="{{ route('login') }}" class="{{ $itemClass }}">
                    <svg class="h-4 w-4 text-caramel" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3H9m9 0-3-3m3 3-3 3" />
                    </svg>
                    Iniciar sesión
                </a>

                <a href="{{ route('register') }}" class="{{ $itemClass }}">
                    <svg class="h-4 w-4 text-caramel" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                    </svg>
                    Crear cuenta
                </a>

                <a href="{{ route('cart.index') }}" class="{{ $itemClass }}">
                    <svg class="h-4 w-4 text-caramel" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                    Mi carrito
                </a>
            </div>
        @endauth
    </div>
</div>
