<x-admin-layout title="Nuevo usuario">
    <x-admin.page-header
        eyebrow="Usuarios"
        title="Nuevo usuario"
        description="Crea una cuenta y asígnale los roles que necesite."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.users.index')">
                Volver a usuarios
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.users._form')
</x-admin-layout>
