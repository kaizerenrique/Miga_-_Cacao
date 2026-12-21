<x-admin-layout title="Nuevo permiso">
    <x-admin.page-header
        eyebrow="Permisos"
        title="Nuevo permiso"
        description="Registra una nueva acción para asignarla a los roles."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.permissions.index')">
                Volver a permisos
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.permissions._form')
</x-admin-layout>
