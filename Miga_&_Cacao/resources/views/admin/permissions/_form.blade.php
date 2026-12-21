@php
    $isEdit = $permission->exists;
@endphp

<x-validation-errors class="mb-6" />

<form
    method="POST"
    action="{{ $isEdit ? route('admin.permissions.update', $permission) : route('admin.permissions.store') }}"
    class="space-y-8"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
        <div class="max-w-xl">
            <x-label for="name" value="Nombre del permiso" />

            <x-input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $permission->name) }}"
                class="mt-1 block w-full font-mono"
                required
                autofocus
                autocomplete="off"
                placeholder="productos.crear"
            />

            <p class="mt-2 text-xs leading-relaxed text-chocolate/70">
                Usa el formato <span class="font-mono">módulo.acción</span> en minúsculas y sin espacios
                (por ejemplo: <span class="font-mono">productos.crear</span> o <span class="font-mono">pedidos.ver</span>).
            </p>

            <x-input-error for="name" class="mt-2" />
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3">
        <x-admin.button-link variant="secondary" :href="route('admin.permissions.index')">
            Cancelar
        </x-admin.button-link>

        <x-button>
            {{ $isEdit ? 'Guardar cambios' : 'Crear permiso' }}
        </x-button>
    </div>
</form>
