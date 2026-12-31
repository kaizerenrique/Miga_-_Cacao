@php
    $pageTitle = $selectedCategory ? $selectedCategory->name : 'Catálogo de productos';
    $hasFilters = filled($search) || $selectedCategory || filled($type);
    $typeOptions = ['' => 'Todos'] + \App\Models\Product::TYPES;
    $catalogDescription = $selectedCategory?->description ?: 'Insumos seleccionados para tus recetas y postres artesanales hechos por encargo.';
    $catalogCanonical = $selectedCategory
        ? route('catalog.index', ['category' => $selectedCategory->slug])
        : route('catalog.index');
@endphp

<x-landing.layout
    :title="$pageTitle.' — Miga & Cacao'"
    :description="\Illuminate\Support\Str::limit($catalogDescription, 155)"
    :canonical="$catalogCanonical"
    :store-address="$storeAddress"
>
    <section class="relative overflow-hidden bg-cream pb-14 pt-28 lg:pb-20 lg:pt-36">
        <div class="pointer-events-none absolute -right-24 top-24 h-96 w-96 rounded-full bg-gold/15 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <nav aria-label="Ruta de navegación" class="flex flex-wrap items-center gap-2 text-[0.68rem] font-bold uppercase tracking-[0.18em] text-chocolate/60">
                <a href="{{ route('home') }}" class="transition hover:text-cacao">Inicio</a>
                <span aria-hidden="true">/</span>
                @if ($selectedCategory)
                    <a href="{{ route('catalog.index') }}" class="transition hover:text-cacao">Catálogo</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-cacao">{{ $selectedCategory->name }}</span>
                @else
                    <span class="text-cacao">Catálogo</span>
                @endif
            </nav>

            <div data-reveal class="mt-6 max-w-2xl">
                <p class="eyebrow text-cacao">Explora la tienda</p>
                <h1 class="mt-4 font-display text-4xl font-semibold leading-tight text-espresso sm:text-5xl">
                    {{ $pageTitle }}
                </h1>
                <span class="mt-5 block h-px w-16 rounded-full bg-gold" aria-hidden="true"></span>
                <p class="mt-4 text-base leading-relaxed text-chocolate/75 sm:text-lg">
                    {{ $selectedCategory?->description ?: 'Insumos seleccionados para tus recetas y postres artesanales hechos por encargo.' }}
                </p>
            </div>
        </div>
    </section>

    <section class="bg-ivory py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <div class="grid gap-10 lg:grid-cols-[17rem_1fr] lg:gap-14">
                <aside aria-label="Filtros del catálogo" class="space-y-8">
                    <form method="GET" action="{{ route('catalog.index') }}" class="space-y-3">
                        @if ($selectedCategory)
                            <input type="hidden" name="category" value="{{ $selectedCategory->slug }}">
                        @endif
                        @if ($type !== '')
                            <input type="hidden" name="type" value="{{ $type }}">
                        @endif

                        <label for="catalog-search" class="block text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">
                            Buscar
                        </label>
                        <div class="flex gap-2">
                            <input
                                id="catalog-search"
                                type="search"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Nombre o descripción..."
                                class="block w-full rounded-full border-cacao/30 bg-cream/40 px-4 py-2.5 text-sm text-espresso placeholder:text-chocolate/50 focus:border-caramel focus:ring-caramel"
                            >
                            <button type="submit" class="btn-brand !px-4 !py-2.5 !text-[0.65rem]">Buscar</button>
                        </div>
                    </form>

                    <div>
                        <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Categorías</p>

                        <ul class="mt-4 space-y-1.5">
                            <li>
                                <a
                                    href="{{ route('catalog.index', array_filter(['search' => $search, 'type' => $type])) }}"
                                    @class([
                                        'flex items-center justify-between gap-3 rounded-xl px-3 py-2 text-sm transition',
                                        'bg-espresso text-cream' => ! $selectedCategory,
                                        'text-chocolate/80 hover:bg-cream hover:text-cacao' => $selectedCategory,
                                    ])
                                >
                                    <span>Todas</span>
                                    <span class="text-xs font-semibold {{ $selectedCategory ? 'text-chocolate/50' : 'text-gold' }}">
                                        {{ $categories->sum('products_count') }}
                                    </span>
                                </a>
                            </li>

                            @foreach ($categories as $category)
                                <li>
                                    <a
                                        href="{{ route('catalog.index', array_filter(['search' => $search, 'type' => $type, 'category' => $category->slug])) }}"
                                        @class([
                                            'flex items-center justify-between gap-3 rounded-xl px-3 py-2 text-sm transition',
                                            'bg-espresso text-cream' => $selectedCategory?->id === $category->id,
                                            'text-chocolate/80 hover:bg-cream hover:text-cacao' => $selectedCategory?->id !== $category->id,
                                        ])
                                    >
                                        <span>{{ $category->name }}</span>
                                        <span class="text-xs font-semibold {{ $selectedCategory?->id === $category->id ? 'text-gold' : 'text-chocolate/50' }}">
                                            {{ $category->products_count }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Tipo de producto</p>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($typeOptions as $value => $label)
                                <a
                                    href="{{ route('catalog.index', array_filter(['search' => $search, 'category' => $selectedCategory?->slug, 'type' => $value])) }}"
                                    @class([
                                        'inline-flex items-center rounded-full border px-3.5 py-1.5 text-xs font-semibold transition',
                                        'border-espresso bg-espresso text-cream' => $type === $value,
                                        'border-espresso/15 text-chocolate hover:border-caramel hover:text-cacao' => $type !== $value,
                                    ])
                                >
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    @if ($hasFilters)
                        <a
                            href="{{ route('catalog.index') }}"
                            class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.16em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel"
                        >
                            Limpiar filtros
                        </a>
                    @endif
                </aside>

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-espresso/10 pb-4">
                        <p class="text-sm text-chocolate/75">
                            {{ $products->total() }} {{ $products->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}
                        </p>
                    </div>

                    @if ($products->isEmpty())
                        <div class="mt-10 rounded-3xl border border-dashed border-espresso/15 bg-cream/40 px-6 py-14 text-center">
                            <p class="font-display text-2xl font-semibold text-espresso">No encontramos productos</p>
                            <p class="mt-2 text-sm text-chocolate/70">
                                Prueba con otro término de búsqueda o revisa otra categoría.
                            </p>
                            @if ($hasFilters)
                                <a href="{{ route('catalog.index') }}" class="btn-outline-brand mt-6 !px-6 !py-3">Ver todo el catálogo</a>
                            @endif
                        </div>
                    @else
                        <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($products as $product)
                                <x-landing.product-card
                                    :image-url="$product->image_url"
                                    :title="$product->name"
                                    :tag="$product->category?->name ?? 'Producto'"
                                    :description="$product->short_description ?? ''"
                                    :price="$product->formattedPrice()"
                                    :bs-price="$product->formattedBolivarsPrice($bcvRate)"
                                    :status="$product->stockStatusLabel()"
                                    :href="route('products.show', $product)"
                                />
                            @endforeach
                        </div>

                        {{ $products->links('landing.partials.pagination') }}

                        @if ($bcvRate)
                            <p class="mt-6 text-center text-xs leading-relaxed text-chocolate/65">
                                Precios en bolívares calculados a la tasa oficial del BCV:
                                <span class="font-semibold text-cacao">Bs. {{ number_format($bcvRate, 2, ',', '.') }} por USD</span>.
                                Montos referenciales sujetos a la variación del día.
                            </p>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-landing.layout>
