<x-admin-layout :title="'Editar rol: '.$role->name">
    <x-admin.page-header
        eyebrow="Roles"
        :title="'Editar rol: '.$role->name"
        description="Actualiza el nombre del rol o los permisos que tiene asignados."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.roles.index')">
                Volver a roles
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.roles._form')
</x-admin-layout>
