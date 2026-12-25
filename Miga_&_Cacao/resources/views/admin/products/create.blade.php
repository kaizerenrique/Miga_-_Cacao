<x-admin-layout title="Nuevo producto">
    <x-admin.page-header
        eyebrow="Catálogo"
        title="Nuevo producto"
        description="Agrega un producto al catálogo con su categoría, precio e imagen."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.products.index')">
                Volver a productos
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.products._form')
</x-admin-layout>
