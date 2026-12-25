<x-admin-layout title="Categorías">
    <x-admin.page-header
        eyebrow="Catálogo"
        title="Categorías"
        description="Organiza los productos del catálogo y controla qué categorías se muestran en la tienda."
    >
        <x-slot name="actions">
            @can('categories.create')
                <x-admin.button-link :href="route('admin.categories.create')">Nueva categoría</x-admin.button-link>
            @endcan
        </x-slot>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.categories.index') }}" class="mb-6 flex flex-wrap items-center gap-3">
        <div class="w-full sm:max-w-xs">
            <label for="search-categories" class="sr-only">Buscar categorías</label>
            <input
                id="search-categories"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Buscar categorías..."
                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso placeholder:text-chocolate/50 focus:border-caramel focus:ring-caramel"
            >
        </div>

        <x-button>Buscar</x-button>

        @if ($search !== '')
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold uppercase tracking-widest text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                Limpiar
            </a>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-espresso/10 text-left text-sm">
                <thead class="bg-cream/60 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">
                    <tr>
                        <th scope="col" class="px-6 py-4">Categoría</th>
                        <th scope="col" class="px-6 py-4">Orden</th>
                        <th scope="col" class="px-6 py-4 text-center">Productos</th>
                        <th scope="col" class="px-6 py-4">Estado</th>
                        <th scope="col" class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-espresso/5">
                    @forelse ($categories as $category)
                        <tr class="align-top transition hover:bg-cream/40">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-cream">
                                        <img
                                            src="{{ $category->image_url }}"
                                            alt="{{ $category->name }}"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                        >
                                    </div>

                                    <div class="min-w-0">
                                        <p class="font-medium text-espresso">{{ $category->name }}</p>
                                        <p class="mt-0.5 font-mono text-xs text-chocolate/55">{{ $category->slug }}</p>

                                        @if ($category->description)
                                            <p class="mt-1 max-w-md truncate text-xs text-chocolate/65">{{ $category->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="font-mono text-xs text-chocolate/70">{{ $category->sort_order }}</span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex min-w-8 items-center justify-center rounded-full bg-cream px-2.5 py-1 text-xs font-semibold text-cacao">
                                    {{ $category->products_count }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @if ($category->is_active)
                                    <span class="inline-flex rounded-full bg-cacao/10 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-cacao">
                                        Activa
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-cream px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-chocolate/60">
                                        Inactiva
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @can('categories.edit')
                                        <x-admin.button-link variant="secondary" :href="route('admin.categories.edit', $category)">
                                            Editar
                                        </x-admin.button-link>
                                    @endcan

                                    @can('categories.delete')
                                        @if ($category->products_count === 0)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.categories.destroy', $category) }}"
                                                onsubmit="return confirm('¿Eliminar la categoría {{ $category->name }}? Esta acción no se puede deshacer.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <x-danger-button>Eliminar</x-danger-button>
                                            </form>
                                        @else
                                            <span
                                                class="inline-flex cursor-not-allowed items-center rounded-md border border-cacao/20 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-chocolate/40"
                                                title="Tiene productos asignados."
                                            >
                                                Eliminar
                                            </span>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="font-display text-xl font-semibold text-espresso">
                                    {{ $search !== '' ? 'No encontramos categorías para esa búsqueda.' : 'Aún no hay categorías registradas.' }}
                                </p>
                                <p class="mt-1 text-sm text-chocolate/70">
                                    {{ $search !== '' ? 'Prueba con otro término o limpia el filtro.' : 'Crea la primera categoría para organizar el catálogo.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links('admin.partials.pagination') }}
    </div>
</x-admin-layout>
