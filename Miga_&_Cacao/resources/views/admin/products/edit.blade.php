<x-admin-layout :title="'Editar producto: '.$product->name">
    <x-admin.page-header
        eyebrow="Catálogo"
        :title="'Editar producto: '.$product->name"
        description="Actualiza la información, el precio, la imagen o la visibilidad del producto."
    >
        <x-slot name="actions">
            <x-admin.button-link variant="secondary" :href="route('admin.products.index')">
                Volver a productos
            </x-admin.button-link>
        </x-slot>
    </x-admin.page-header>

    @include('admin.products._form')
</x-admin-layout>
