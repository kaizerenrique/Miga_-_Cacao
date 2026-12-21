<x-admin-layout title="Nuevo rol">
    <x-admin.page-header
        eyebrow="Roles"
        title="Nuevo rol"
        description="Crea un perfil y asígnale los permisos que necesite."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.roles.index')">
                Volver a roles
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.roles._form')
</x-admin-layout>
