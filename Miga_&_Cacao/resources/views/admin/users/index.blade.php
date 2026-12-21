<x-admin-layout title="Usuarios">
    <x-admin.page-header
        eyebrow="Control de acceso"
        title="Usuarios"
        description="Administra las cuentas del sistema y los roles asignados a cada una."
    >
        <x-slot name="actions">
            @can('users.create')
                <x-admin.button-link :href="route('admin.users.create')">Nuevo usuario</x-admin.button-link>
            @endcan
        </x-slot>
    </x-admin.page-header>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 flex flex-wrap items-end gap-3">
        <div class="w-full sm:max-w-xs">
            <label for="search-users" class="sr-only">Buscar usuarios</label>
            <input
                id="search-users"
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Buscar por nombre o correo..."
                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso placeholder:text-chocolate/50 focus:border-caramel focus:ring-caramel"
            >
        </div>

        <div class="w-full sm:w-48">
            <label for="role-filter" class="sr-only">Filtrar por rol</label>
            <select
                id="role-filter"
                name="role"
                class="block w-full rounded-full border-cacao/30 bg-ivory px-4 py-2 text-sm text-espresso focus:border-caramel focus:ring-caramel"
            >
                <option value="">Todos los roles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" @selected($roleFilter === $role->name)>
                        {{ \App\Support\AdminPermissions::roleLabel($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <x-button>Buscar</x-button>

        @if ($search !== '' || $roleFilter !== '')
            <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold uppercase tracking-widest text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                Limpiar
            </a>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-espresso/10 text-left text-sm">
                <thead class="bg-cream/60 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-cacao">
                    <tr>
                        <th scope="col" class="px-6 py-4">Usuario</th>
                        <th scope="col" class="px-6 py-4">Roles</th>
                        <th scope="col" class="px-6 py-4">Estado</th>
                        <th scope="col" class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-espresso/5">
                    @forelse ($users as $user)
                        @php
                            $isSelf = $user->id === $currentUserId;
                            $isLastAdmin = $adminCount <= 1 && $user->hasRole(\App\Support\AdminPermissions::ROLE_ADMIN, \App\Support\AdminPermissions::GUARD);
                            $deleteBlockedReason = $isSelf
                                ? 'No puedes eliminar tu propia cuenta.'
                                : ($isLastAdmin ? 'No se puede eliminar el último administrador.' : null);
                        @endphp

                        <tr class="align-top transition hover:bg-cream/40">
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium text-espresso">{{ $user->name }}</span>

                                    @if ($isSelf)
                                        <span class="rounded-full bg-espresso px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.14em] text-gold">
                                            Tú
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1 text-xs text-chocolate/60">{{ $user->email }}</p>

                                @if ($user->phone)
                                    <p class="mt-1 font-mono text-xs text-chocolate/60">
                                        Tel: {{ $user->phone->formatted_number }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if ($user->roles->isEmpty())
                                    <span class="text-xs text-chocolate/50">Sin roles</span>
                                @else
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($user->roles as $role)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-cream px-2.5 py-1 text-[0.68rem] font-semibold text-cacao">
                                                {{ \App\Support\AdminPermissions::roleLabel($role->name) }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if ($user->email_verified_at)
                                    <span class="inline-flex rounded-full bg-cacao/10 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-cacao">
                                        Verificado
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-gold/20 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-chocolate">
                                        Pendiente
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @can('users.edit')
                                        <x-admin.button-link variant="secondary" :href="route('admin.users.edit', $user)">
                                            Editar
                                        </x-admin.button-link>
                                    @endcan

                                    @can('users.delete')
                                        @if ($deleteBlockedReason === null)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.users.destroy', $user) }}"
                                                onsubmit="return confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <x-danger-button>Eliminar</x-danger-button>
                                            </form>
                                        @else
                                            <span
                                                class="inline-flex cursor-not-allowed items-center rounded-md border border-cacao/20 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-chocolate/40"
                                                title="{{ $deleteBlockedReason }}"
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
                                    {{ $search !== '' || $roleFilter !== '' ? 'No encontramos usuarios con esos filtros.' : 'Aún no hay usuarios registrados.' }}
                                </p>
                                <p class="mt-1 text-sm text-chocolate/70">
                                    {{ $search !== '' || $roleFilter !== '' ? 'Prueba con otro término o limpia los filtros.' : 'Crea el primer usuario para empezar a asignar accesos.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links('admin.partials.pagination') }}
    </div>
</x-admin-layout>
