@props(['logo', 'address' => null, 'reference' => null])

@php
    $isHome = request()->routeIs('home');
    $homeUrl = route('home');
    $sectionUrl = fn (string $hash): string => $isHome ? $hash : $homeUrl.$hash;
@endphp

<footer class="bg-espresso text-cream">
    <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:px-10 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-[1.25fr_.7fr_.85fr_1fr]">
            <div>
                <a href="{{ $sectionUrl('#inicio') }}" class="inline-block" aria-label="Miga & Cacao — Ir al inicio">
                    <img
                        src="{{ $logo }}"
                        alt="Miga & Cacao"
                        width="1536"
                        height="1024"
                        loading="lazy"
                        class="h-24 w-auto"
                    >
                </a>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-cream/70">
                    Ingredientes para crear, sabores para disfrutar. Insumos de repostería
                    y postres artesanales por encargo.
                </p>
                <div class="mt-6 flex gap-3">
                    <a
                        href="https://www.instagram.com/migaycacao/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-cream/20 text-cream/80 transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        aria-label="Instagram de Miga & Cacao"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none" />
                        </svg>
                    </a>
                    <a
                        href="https://wa.me/584121234567"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-cream/20 text-cream/80 transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        aria-label="WhatsApp de Miga & Cacao"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                    </a>
                    <a
                        href="mailto:hola@migaycacao.com"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-cream/20 text-cream/80 transition hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        aria-label="Correo electrónico de Miga & Cacao"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="font-display text-lg text-gold">Navegación</h3>
                <ul class="mt-5 space-y-3 text-sm text-cream/75">
                    <li><a href="{{ $sectionUrl('#inicio') }}" class="transition hover:text-gold">Inicio</a></li>
                    <li><a href="{{ route('catalog.index') }}" class="transition hover:text-gold">Catálogo</a></li>
                    <li><a href="{{ $sectionUrl('#categorias') }}" class="transition hover:text-gold">Categorías</a></li>
                    <li><a href="{{ $sectionUrl('#nosotros') }}" class="transition hover:text-gold">Nosotros</a></li>
                    <li><a href="{{ $sectionUrl('#galeria') }}" class="transition hover:text-gold">Galería</a></li>
                    <li><a href="{{ $sectionUrl('#contacto') }}" class="transition hover:text-gold">Contacto</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="transition hover:text-gold">Mi panel</a></li>
                        <li><a href="{{ route('account.orders.index') }}" class="transition hover:text-gold">Mis pedidos</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="transition hover:text-gold">Iniciar sesión</a></li>
                        <li><a href="{{ route('register') }}" class="transition hover:text-gold">Crear cuenta</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h3 class="font-display text-lg text-gold">Categorías</h3>
                <ul class="mt-5 space-y-3 text-sm text-cream/75">
                    @forelse ($footerCategories ?? [] as $category)
                        <li>
                            <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="transition hover:text-gold">
                                {{ $category->name }}
                            </a>
                        </li>
                    @empty
                        <li>
                            <a href="{{ route('catalog.index') }}" class="transition hover:text-gold">Catálogo de productos</a>
                        </li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h3 class="font-display text-lg text-gold">Contacto</h3>
                <ul class="mt-5 space-y-4 text-sm text-cream/75">
                    <li>
                        <a href="mailto:hola@migaycacao.com" class="transition hover:text-gold">hola@migaycacao.com</a>
                    </li>
                    <li>
                        <a href="tel:+584121234567" class="transition hover:text-gold">+58 412 123 4567</a>
                    </li>
                    @if ($address)
                        <li>
                            {{ $address }}
                            @if ($reference)
                                <span class="block text-xs text-cream/55">{{ $reference }}</span>
                            @endif
                        </li>
                    @endif
                    <li>Lun – Sáb · 9:00 a 18:00</li>
                    <li>Retiro y delivery coordinado</li>
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-3 border-t border-cream/10 pt-6 text-xs text-cream/50 sm:flex-row">
            <p>© {{ date('Y') }} Miga &amp; Cacao. Todos los derechos reservados.</p>
            <p>Hecho con calma, cacao y buenos ingredientes.</p>
        </div>
    </div>
</footer>
