@props(['categories'])

<section id="categorias" class="bg-ivory py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
        <x-landing.section-heading
            eyebrow="Explora la tienda"
            title="Todo para endulzar tus ideas"
            description="Desde los insumos esenciales hasta el postre terminado: curamos cada detalle para que cocinar y compartir sea una experiencia deliciosa."
        />

        @if ($categories->isEmpty())
            <p class="mt-12 text-center text-sm text-chocolate/70 lg:mt-16">
                Muy pronto estaremos publicando nuestras categorías.
            </p>
        @else
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:mt-16 lg:grid-cols-4">
                @foreach ($categories as $category)
                    <x-landing.category-card
                        :image-url="$category->image_url"
                        :title="$category->name"
                        :description="$category->description ?? ''"
                        :href="route('catalog.index', ['category' => $category->slug])"
                    />
                @endforeach
            </div>
        @endif
    </div>
</section>
