@php
    $isEdit = $role->exists;
    $selectedPermissions = old('permissions', $rolePermissions ?? []);
    $isAdminRole = $role->name === \App\Support\AdminPermissions::ROLE_ADMIN;
@endphp

<x-validation-errors class="mb-6" />

<form
    method="POST"
    action="{{ $isEdit ? route('admin.roles.update', $role) : route('admin.roles.store') }}"
    class="space-y-8"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
        <div class="max-w-xl">
            <x-label for="name" value="Nombre del rol" />

            <x-input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $role->name) }}"
                class="mt-1 block w-full font-mono"
                required
                autofocus
                autocomplete="off"
                placeholder="vendedor"
                :readonly="$isAdminRole"
            />

            @if ($isAdminRole)
                <p class="mt-2 text-xs text-chocolate/70">
                    El rol <span class="font-mono">admin</span> es el rol base del sistema y no puede renombrarse.
                </p>
            @else
                <p class="mt-2 text-xs text-chocolate/70">
                    Usa minúsculas y sin espacios (por ejemplo: <span class="font-mono">vendedor</span>).
                </p>
            @endif

            <x-input-error for="name" class="mt-2" />
        </div>
    </div>

    <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
        <div class="border-b border-espresso/10 pb-4">
            <h3 class="font-display text-xl font-semibold text-espresso">Permisos del rol</h3>
            <p class="mt-1 text-sm text-chocolate/70">Selecciona las acciones que podrá realizar este rol.</p>
        </div>

        @if ($permissionGroups->isEmpty())
            <p class="mt-6 text-sm text-chocolate/70">
                Aún no hay permisos registrados.
                @can('permissions.create')
                    <a href="{{ route('admin.permissions.create') }}" class="font-semibold text-cacao underline decoration-caramel decoration-2 underline-offset-4 hover:text-caramel">
                        Crea el primero
                    </a>.
                @endcan
            </p>
        @else
            <div class="mt-6 space-y-6">
                @foreach ($permissionGroups as $module => $permissions)
                    <fieldset>
                        <legend class="text-[0.68rem] font-bold uppercase tracking-[0.18em] text-cacao">
                            {{ $module }}
                        </legend>

                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @foreach ($permissions as $permission)
                                <label class="flex items-start gap-3 rounded-xl border border-espresso/10 bg-cream/40 p-3.5 transition hover:border-gold/60">
                                    <x-checkbox
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        :checked="in_array($permission->name, $selectedPermissions, true)"
                                        class="mt-0.5"
                                    />

                                    <span class="min-w-0">
                                        <span class="block text-sm font-medium text-espresso">
                                            {{ \App\Support\AdminPermissions::label($permission->name) }}
                                        </span>
                                        <span class="mt-0.5 block break-all font-mono text-[0.68rem] text-chocolate/60">
                                            {{ $permission->name }}
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>
        @endif

        <x-input-error for="permissions" class="mt-2" />
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3">
        <x-admin.button-link variant="secondary" :href="route('admin.roles.index')">
            Cancelar
        </x-admin.button-link>

        <x-button>
            {{ $isEdit ? 'Guardar cambios' : 'Crear rol' }}
        </x-button>
    </div>
</form>
