@props(['storeAddress' => null])

<section id="contacto" class="bg-cream py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
        <div class="grid gap-10 lg:grid-cols-[1.05fr_.95fr] lg:gap-16">
            <div data-reveal>
                <x-landing.section-heading
                    align="left"
                    eyebrow="Contacto"
                    title="Hagamos algo delicioso juntos"
                    description="¿Tienes un antojo en mente o necesitas insumos para tu próximo proyecto? Escríbenos y te ayudamos a hacerlo realidad."
                />

                <div class="mt-10 grid gap-4 sm:grid-cols-2">
                    <a
                        href="mailto:hola@migaycacao.com"
                        class="group flex items-start gap-4 rounded-2xl border border-espresso/10 bg-ivory p-5 transition duration-300 hover:-translate-y-0.5 hover:border-gold hover:shadow-card"
                    >
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cream text-cacao transition group-hover:bg-espresso group-hover:text-gold">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-[0.62rem] font-bold uppercase tracking-[0.2em] text-cacao">Correo</span>
                            <span class="mt-1 block font-display text-lg text-espresso">hola@migaycacao.com</span>
                        </span>
                    </a>

                    <a
                        href="https://wa.me/584129918810"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-start gap-4 rounded-2xl border border-espresso/10 bg-ivory p-5 transition duration-300 hover:-translate-y-0.5 hover:border-gold hover:shadow-card"
                    >
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cream text-cacao transition group-hover:bg-espresso group-hover:text-gold">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-[0.62rem] font-bold uppercase tracking-[0.2em] text-cacao">WhatsApp</span>
                            <span class="mt-1 block font-display text-lg text-espresso">+58 412 991 8810</span>
                        </span>
                    </a>

                    <a
                        href="https://www.instagram.com/migaycacao/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-start gap-4 rounded-2xl border border-espresso/10 bg-ivory p-5 transition duration-300 hover:-translate-y-0.5 hover:border-gold hover:shadow-card"
                    >
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cream text-cacao transition group-hover:bg-espresso group-hover:text-gold">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-[0.62rem] font-bold uppercase tracking-[0.2em] text-cacao">Instagram</span>
                            <span class="mt-1 block font-display text-lg text-espresso">@migaycacao</span>
                        </span>
                    </a>

                    <div class="flex items-start gap-4 rounded-2xl border border-espresso/10 bg-ivory p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cream text-cacao">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 1.8" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-[0.62rem] font-bold uppercase tracking-[0.2em] text-cacao">Horario</span>
                            <span class="mt-1 block font-display text-base leading-snug text-espresso">Lun – Sáb · 9:00 a 18:00</span>
                            <span class="mt-1 block text-xs text-chocolate/70">Retiro y delivery coordinado</span>
                        </span>
                    </div>

                    @if (! empty($storeAddress['formatted']))
                        <div class="flex items-start gap-4 rounded-2xl border border-espresso/10 bg-ivory p-5 sm:col-span-2">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cream text-cacao">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </span>
                            <span>
                                <span class="block text-[0.62rem] font-bold uppercase tracking-[0.2em] text-cacao">Dirección</span>
                                <span class="mt-1 block font-display text-lg leading-snug text-espresso">{{ $storeAddress['formatted'] }}</span>
                                @if (! empty($storeAddress['reference']))
                                    <span class="mt-1 block text-xs text-chocolate/70">{{ $storeAddress['reference'] }}</span>
                                @endif
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="relative overflow-hidden rounded-[2rem] bg-espresso p-8 text-cream shadow-soft sm:p-10" data-reveal>
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full border border-gold/20" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -right-8 -top-8 h-40 w-40 rounded-full border border-gold/20" aria-hidden="true"></div>

                <p class="eyebrow text-gold">Pedidos por encargo</p>
                <h3 class="mt-3 font-display text-3xl font-semibold leading-tight sm:text-4xl">Cuéntanos tu idea</h3>
                <p class="mt-4 text-base leading-relaxed text-cream/75">
                    Para cotizar tu pedido, envíanos estos detalles:
                </p>

                <ul class="mt-6 space-y-3 text-sm text-cream/85">
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                        Tipo de celebración o producto
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                        Porciones aproximadas o cantidad
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                        Fecha en que lo necesitas
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                        Sabores, colores o referencias
                    </li>
                </ul>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a
                        href="https://wa.me/584129918810"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex flex-1 items-center justify-center rounded-full bg-gold px-4 py-3.5 text-center text-[0.7rem] font-bold uppercase tracking-[0.14em] text-espresso transition duration-300 hover:-translate-y-0.5 hover:bg-cream focus:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-espresso"
                    >
                        Escribir por WhatsApp
                    </a>
                    <a
                        href="mailto:hola@migaycacao.com"
                        class="inline-flex flex-1 items-center justify-center rounded-full border border-cream/30 px-4 py-3.5 text-center text-[0.7rem] font-bold uppercase tracking-[0.14em] text-cream transition duration-300 hover:-translate-y-0.5 hover:border-gold hover:text-gold focus:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-espresso"
                    >
                        Enviar correo
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
