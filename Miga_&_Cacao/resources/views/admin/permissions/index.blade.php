<x-admin-layout title="Permisos">
    <x-admin.page-header
        eyebrow="Control de acceso"
        title="Permisos"
        description="Administra las acciones disponibles que pueden asignarse a los roles."
    >
        <x-slot name="actions">
            @can('permissions.create')
                <x-admin.button-link :href="route('admin.permissions.create')">Nuevo permiso</x-admin.button-link>
            @endcan
        </x-slot>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.permissions.index') }}" class="mb-6 flex flex-wrap items-center gap-3">
        <div class="w-full sm:max-w-xs">
            <label for="search-permissions" class="sr-only">Buscar permisos</label>
            <input
                id="search-permissions"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Buscar permisos..."
                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso placeholder:text-chocolate/50 focus:border-caramel focus:ring-caramel"
            >
        </div>

        <x-button>Buscar</x-button>

        @if ($search !== '')
            <a href="{{ route('admin.permissions.index') }}" class="text-xs font-semibold uppercase tracking-widest text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                Limpiar
            </a>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-espresso/10 text-left text-sm">
                <thead class="bg-cream/60 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">
                    <tr>
                        <th scope="col" class="px-6 py-4">Permiso</th>
                        <th scope="col" class="px-6 py-4">Módulo</th>
                        <th scope="col" class="px-6 py-4 text-center">Roles</th>
                        <th scope="col" class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-espresso/5">
                    @forelse ($permissions as $permission)
                        @php
                            $permissionLabel = \App\Support\AdminPermissions::label($permission->name);
                        @endphp

                        <tr class="align-top transition hover:bg-cream/40">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm font-semibold text-espresso">{{ $permission->name }}</span>

                                <p class="mt-1 text-xs text-chocolate/60">
                                    {{ $permissionLabel !== $permission->name ? $permissionLabel : 'Permiso personalizado' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full bg-cream px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-cacao">
                                    {{ \Illuminate\Support\Str::before($permission->name, '.') }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex min-w-8 items-center justify-center rounded-full bg-cream px-2.5 py-1 text-xs font-semibold text-cacao">
                                    {{ $permission->roles_count }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @can('permissions.edit')
                                        <x-admin.button-link variant="secondary" :href="route('admin.permissions.edit', $permission)">
                                            Editar
                                        </x-admin.button-link>
                                    @endcan

                                    @can('permissions.delete')
                                        @if ($permission->roles_count === 0)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.permissions.destroy', $permission) }}"
                                                onsubmit="return confirm('¿Eliminar el permiso {{ $permission->name }}? Esta acción no se puede deshacer.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <x-danger-button>Eliminar</x-danger-button>
                                            </form>
                                        @else
                                            <span
                                                class="inline-flex cursor-not-allowed items-center rounded-md border border-cacao/20 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-chocolate/40"
                                                title="El permiso está asignado a uno o más roles."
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
                            <td colspan="4" class="px-6 py-12 text-center">
                                <p class="font-display text-xl font-semibold text-espresso">
                                    {{ $search !== '' ? 'No encontramos permisos para esa búsqueda.' : 'Aún no hay permisos registrados.' }}
                                </p>
                                <p class="mt-1 text-sm text-chocolate/70">
                                    {{ $search !== '' ? 'Prueba con otro término o limpia el filtro.' : 'Crea el primer permiso para empezar a definir accesos.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $permissions->links('admin.partials.pagination') }}
    </div>
</x-admin-layout>
