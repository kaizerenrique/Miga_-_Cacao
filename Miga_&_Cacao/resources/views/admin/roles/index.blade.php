<x-admin-layout title="Roles">
    <x-admin.page-header
        eyebrow="Control de acceso"
        title="Roles"
        description="Administra los perfiles del sistema y los permisos asignados a cada uno."
    >
        <x-slot name="actions">
            @can('roles.create')
                <x-admin.button-link :href="route('admin.roles.create')">Nuevo rol</x-admin.button-link>
            @endcan
        </x-slot>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.roles.index') }}" class="mb-6 flex flex-wrap items-center gap-3">
        <div class="w-full sm:max-w-xs">
            <label for="search-roles" class="sr-only">Buscar roles</label>
            <input
                id="search-roles"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Buscar roles..."
                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso placeholder:text-chocolate/50 focus:border-caramel focus:ring-caramel"
            >
        </div>

        <x-button>Buscar</x-button>

        @if ($search !== '')
            <a href="{{ route('admin.roles.index') }}" class="text-xs font-semibold uppercase tracking-widest text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                Limpiar
            </a>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-espresso/10 text-left text-sm">
                <thead class="bg-cream/60 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">
                    <tr>
                        <th scope="col" class="px-6 py-4">Rol</th>
                        <th scope="col" class="px-6 py-4">Permisos</th>
                        <th scope="col" class="px-6 py-4 text-center">Usuarios</th>
                        <th scope="col" class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-espresso/5">
                    @forelse ($roles as $role)
                        <tr class="align-top transition hover:bg-cream/40">
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-sm font-semibold text-espresso">{{ $role->name }}</span>

                                    @if ($role->name === $adminRole)
                                        <span class="rounded-full bg-espresso px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.14em] text-gold">
                                            Protegido
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1 text-xs text-chocolate/60">
                                    {{ \App\Support\AdminPermissions::roleLabel($role->name) }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                @if ($role->permissions->isEmpty())
                                    <span class="text-xs text-chocolate/50">Sin permisos</span>
                                @else
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($role->permissions->take(3) as $permission)
                                            <span class="rounded-full bg-cream px-2.5 py-1 font-mono text-[0.65rem] text-cacao">
                                                {{ $permission->name }}
                                            </span>
                                        @endforeach

                                        @if ($role->permissions->count() > 3)
                                            <span class="rounded-full bg-cream px-2.5 py-1 text-[0.65rem] font-semibold text-chocolate/60">
                                                +{{ $role->permissions->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex min-w-8 items-center justify-center rounded-full bg-cream px-2.5 py-1 text-xs font-semibold text-cacao">
                                    {{ $role->users_count }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @can('roles.edit')
                                        <x-admin.button-link variant="secondary" :href="route('admin.roles.edit', $role)">
                                            Editar
                                        </x-admin.button-link>
                                    @endcan

                                    @can('roles.delete')
                                        @if ($role->name !== $adminRole && $role->users_count === 0)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.roles.destroy', $role) }}"
                                                onsubmit="return confirm('¿Eliminar el rol {{ $role->name }}? Esta acción no se puede deshacer.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <x-danger-button>Eliminar</x-danger-button>
                                            </form>
                                        @else
                                            <span
                                                class="inline-flex cursor-not-allowed items-center rounded-md border border-cacao/20 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-chocolate/40"
                                                title="{{ $role->name === $adminRole ? 'El rol administrador está protegido.' : 'Tiene usuarios asignados.' }}"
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
                                    {{ $search !== '' ? 'No encontramos roles para esa búsqueda.' : 'Aún no hay roles registrados.' }}
                                </p>
                                <p class="mt-1 text-sm text-chocolate/70">
                                    {{ $search !== '' ? 'Prueba con otro término o limpia el filtro.' : 'Crea el primer rol para empezar a organizar el acceso.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $roles->links('admin.partials.pagination') }}
    </div>
</x-admin-layout>
