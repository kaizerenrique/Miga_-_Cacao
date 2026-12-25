<x-admin-layout title="Productos">
    <x-admin.page-header
        eyebrow="Catálogo"
        title="Productos"
        description="Administra los productos, precios, categorías y cuáles se destacan en la landing."
    >
        <x-slot name="actions">
            @can('products.create')
                <x-admin.button-link :href="route('admin.products.create')">Nuevo producto</x-admin.button-link>
            @endcan
        </x-slot>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-6 flex flex-wrap items-end gap-3">
        <div class="w-full sm:max-w-xs">
            <label for="search-products" class="sr-only">Buscar productos</label>
            <input
                id="search-products"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Buscar productos..."
                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso placeholder:text-chocolate/50 focus:border-caramel focus:ring-caramel"
            >
        </div>

        <div class="w-full sm:w-52">
            <label for="category-filter" class="sr-only">Filtrar por categoría</label>
            <select
                id="category-filter"
                name="category"
                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso focus:border-caramel focus:ring-caramel"
            >
                <option value="">Todas las categorías</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryFilter === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <x-button>Buscar</x-button>

        @if ($search !== '' || $categoryFilter !== '')
            <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold uppercase tracking-widest text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                Limpiar
            </a>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-espresso/10 text-left text-sm">
                <thead class="bg-cream/60 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">
                    <tr>
                        <th scope="col" class="px-6 py-4">Producto</th>
                        <th scope="col" class="px-6 py-4">Categoría</th>
                        <th scope="col" class="px-6 py-4">Tipo / Stock</th>
                        <th scope="col" class="px-6 py-4 text-right">Precio</th>
                        <th scope="col" class="px-6 py-4">Estado</th>
                        <th scope="col" class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-espresso/5">
                    @forelse ($products as $product)
                        <tr class="align-top transition hover:bg-cream/40">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-cream">
                                        <img
                                            src="{{ $product->image_url }}"
                                            alt="{{ $product->name }}"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                        >
                                    </div>

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="font-medium text-espresso">{{ $product->name }}</p>

                                            @if ($product->is_featured)
                                                <span class="rounded-full bg-gold/25 px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.14em] text-chocolate">
                                                    Destacado
                                                </span>
                                            @endif
                                        </div>

                                        <p class="mt-0.5 font-mono text-xs text-chocolate/55">{{ $product->slug }}</p>

                                        @if ($product->short_description)
                                            <p class="mt-1 max-w-md truncate text-xs text-chocolate/65">{{ $product->short_description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full bg-cream px-2.5 py-1 text-[0.65rem] font-semibold text-cacao">
                                    {{ $product->category?->name ?? 'Sin categoría' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span @class([
                                    'inline-flex rounded-full px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em]',
                                    'bg-gold/25 text-chocolate' => $product->isMadeToOrder(),
                                    'bg-cacao/10 text-cacao' => ! $product->isMadeToOrder() && $product->isInStock(),
                                    'bg-chocolate/10 text-chocolate/60' => ! $product->isMadeToOrder() && ! $product->isInStock(),
                                ])>
                                    {{ $product->typeLabel() }}
                                </span>

                                <p class="mt-1.5 text-xs text-chocolate/65">
                                    {{ $product->stockStatusLabel() }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <span class="font-display text-lg font-semibold text-espresso">{{ $product->formattedPrice() }}</span>

                                @if ($bcvRate)
                                    <p class="mt-0.5 text-xs font-semibold text-chocolate/60">{{ $product->formattedBolivarsPrice($bcvRate) }}</p>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if ($product->is_active)
                                    <span class="inline-flex rounded-full bg-cacao/10 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-cacao">
                                        Activo
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-cream px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-chocolate/60">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @can('products.edit')
                                        <x-admin.button-link variant="secondary" :href="route('admin.products.edit', $product)">
                                            Editar
                                        </x-admin.button-link>
                                    @endcan

                                    @can('products.delete')
                                        <form
                                            method="POST"
                                            action="{{ route('admin.products.destroy', $product) }}"
                                            onsubmit="return confirm('¿Eliminar el producto {{ $product->name }}? Esta acción no se puede deshacer.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <x-danger-button>Eliminar</x-danger-button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="font-display text-xl font-semibold text-espresso">
                                    {{ $search !== '' || $categoryFilter !== '' ? 'No encontramos productos con esos filtros.' : 'Aún no hay productos registrados.' }}
                                </p>
                                <p class="mt-1 text-sm text-chocolate/70">
                                    {{ $search !== '' || $categoryFilter !== '' ? 'Prueba con otro término o limpia los filtros.' : 'Crea el primer producto para comenzar a llenar el catálogo.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links('admin.partials.pagination') }}
    </div>
</x-admin-layout>
