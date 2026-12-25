<x-admin-layout title="Nueva categoría">
    <x-admin.page-header
        eyebrow="Catálogo"
        title="Nueva categoría"
        description="Crea una categoría para agrupar los productos de la tienda."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.categories.index')">
                Volver a categorías
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.categories._form')
</x-admin-layout>
