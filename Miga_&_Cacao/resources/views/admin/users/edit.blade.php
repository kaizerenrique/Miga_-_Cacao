<x-admin-layout :title="'Editar usuario: '.$user->name">
    <x-admin.page-header
        eyebrow="Usuarios"
        :title="'Editar usuario: '.$user->name"
        description="Actualiza los datos de la cuenta, su contraseña o los roles asignados."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.users.index')">
                Volver a usuarios
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.users._form')
</x-admin-layout>
