<section id="productos" class="bg-cream py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <x-landing.section-heading
                align="left"
                eyebrow="Favoritos de la casa"
                title="Productos destacados"
                description="Postres hechos por encargo, con ingredientes seleccionados y ese toque casero que se nota en cada bocado."
            />

            <a href="#contacto" class="btn-outline-brand shrink-0 self-start lg:self-auto">Hacer un pedido</a>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:mt-16 lg:grid-cols-4">
            <x-landing.product-card
                image="product-cupcakes.jpg"
                title="Cupcakes artesanales"
                tag="Por encargo"
                description="Bizcocho húmedo de cacao con buttercream y toppings a elección."
            />
            <x-landing.product-card
                image="product-galletas.jpg"
                title="Galletas de mantequilla"
                tag="Por encargo"
                description="Crujientes por fuera y tiernas por dentro, horneadas en pequeños lotes."
            />
            <x-landing.product-card
                image="product-brownies.jpg"
                title="Brownies de cacao intenso"
                tag="Por encargo"
                description="Chocolate profundo y centro fundente, ideales para compartir."
            />
            <x-landing.product-card
                image="product-cheesecake.jpg"
                title="Cheesecake de frutos rojos"
                tag="Por encargo"
                description="Base crocante, crema sedosa y un toque frutal que equilibra."
            />
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-4 rounded-3xl border border-espresso/10 bg-ivory px-6 py-6 text-center sm:flex-row sm:text-left lg:mt-14 lg:px-8">
            <p class="text-sm leading-relaxed text-chocolate/80">
                <span class="font-display text-xl font-semibold text-espresso">¿Buscas insumos para tu próxima receta?</span><br>
                También tenemos harinas, coberturas y detalles para tu obrador.
            </p>
            <a href="#categorias" class="shrink-0 text-[0.7rem] font-bold uppercase tracking-[0.2em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                Ver categorías
            </a>
        </div>
    </div>
</section>
