<x-admin-layout :title="'Editar categoría: '.$category->name">
    <x-admin.page-header
        eyebrow="Catálogo"
        :title="'Editar categoría: '.$category->name"
        description="Actualiza la información de la categoría y su visibilidad en la tienda."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.categories.index')">
                Volver a categorías
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.categories._form')
</x-admin-layout>
