@props(['logo'])

@php
    $isHome = request()->routeIs('home');
    $homeUrl = route('home');
    $sectionUrl = fn (string $hash): string => $isHome ? $hash : $homeUrl.$hash;
    $isCatalogActive = request()->routeIs('catalog.*', 'products.*');
@endphp

<header data-site-header class="fixed inset-x-0 top-0 z-50 border-b border-espresso/10 bg-cream/95 backdrop-blur-md transition-shadow duration-300">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8 lg:h-24 lg:px-10">
        <a href="{{ $sectionUrl('#inicio') }}" class="group flex shrink-0 items-center" aria-label="Miga & Cacao — Ir al inicio">
            <img
                src="{{ $logo }}"
                alt="Miga & Cacao — Ingredientes para crear, sabores para disfrutar"
                width="1536"
                height="1024"
                class="h-16 w-auto transition-transform duration-300 group-hover:scale-[1.03] sm:h-[72px] lg:h-[84px]"
            >
        </a>

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Navegación principal">
            <a href="{{ $sectionUrl('#inicio') }}" class="nav-link">Inicio</a>
            <a href="{{ route('catalog.index') }}" @class(['nav-link', 'text-cacao after:scale-x-100' => $isCatalogActive])>Catálogo</a>
            <a href="{{ $sectionUrl('#categorias') }}" class="nav-link">Categorías</a>
            <a href="{{ $sectionUrl('#nosotros') }}" class="nav-link">Nosotros</a>
            <a href="{{ $sectionUrl('#galeria') }}" class="nav-link">Galería</a>
            <a href="{{ $sectionUrl('#contacto') }}" class="nav-link">Contacto</a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <livewire:cart.cart-indicator />
            <x-landing.account-menu />

            <div class="hidden lg:block">
                <a href="{{ $sectionUrl('#contacto') }}" class="btn-brand !px-6 !py-3">Haz tu pedido</a>
            </div>

            <button
                type="button"
                data-menu-toggle
                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-espresso/15 text-espresso transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel lg:hidden"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Abrir menú"
            >
                <svg data-menu-open class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
                <svg data-menu-close class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" data-mobile-menu class="hidden border-t border-espresso/10 bg-cream px-5 pb-6 pt-2 shadow-soft sm:px-8 lg:hidden">
        <nav class="flex flex-col" aria-label="Navegación móvil">
            <a href="{{ $sectionUrl('#inicio') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Inicio</a>
            <a href="{{ route('catalog.index') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Catálogo</a>
            <a href="{{ $sectionUrl('#categorias') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Categorías</a>
            <a href="{{ $sectionUrl('#nosotros') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Nosotros</a>
            <a href="{{ $sectionUrl('#galeria') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Galería</a>
            <a href="{{ $sectionUrl('#contacto') }}" class="py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Contacto</a>
            <a href="{{ route('cart.index') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Carrito</a>

            @auth
                <a href="{{ route('dashboard') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Mi panel</a>
                <a href="{{ route('account.orders.index') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Mis pedidos</a>
                @if (Route::has('profile.show'))
                    <a href="{{ route('profile.show') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Mi perfil</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="border-b border-espresso/10 py-3.5">
                    @csrf
                    <button type="submit" class="w-full text-left text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">
                        Cerrar sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="border-b border-espresso/10 py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="py-3.5 text-sm font-bold uppercase tracking-[0.16em] text-chocolate transition hover:text-cacao">Crear cuenta</a>
            @endauth

            <a href="{{ $sectionUrl('#contacto') }}" class="btn-brand mt-4 w-full">Haz tu pedido</a>
        </nav>
    </div>
</header>
