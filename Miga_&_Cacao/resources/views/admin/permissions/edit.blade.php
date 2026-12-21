<x-admin-layout :title="'Editar permiso: '.$permission->name">
    <x-admin.page-header
        eyebrow="Permisos"
        :title="'Editar permiso: '.$permission->name"
        description="Actualiza el identificador del permiso. Los roles que lo tengan asignado conservarán el acceso."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.permissions.index')">
                Volver a permisos
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.permissions._form')
</x-admin-layout>
