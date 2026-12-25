@php
    $isEdit = $category->exists;
@endphp

<x-validation-errors class="mb-6" />

<form
    method="POST"
    action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
    enctype="multipart/form-data"
    class="space-y-8"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
        <div class="border-b border-espresso/10 pb-4">
            <h3 class="font-display text-xl font-semibold text-espresso">Datos de la categoría</h3>
            <p class="mt-1 text-sm text-chocolate/70">El identificador (slug) se genera automáticamente a partir del nombre.</p>
        </div>

        <div class="mt-6 grid gap-5">
            <div class="max-w-xl">
                <x-label for="name" value="Nombre de la categoría" />
                <x-input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $category->name) }}"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    autocomplete="off"
                />
                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="max-w-xl">
                <x-label for="description" value="Descripción" />
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                    placeholder="Describe brevemente qué productos encontrarás en esta categoría."
                >{{ old('description', $category->description) }}</textarea>
                <x-input-error for="description" class="mt-2" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <x-label for="sort_order" value="Orden de aparición" />
                    <x-input
                        id="sort_order"
                        name="sort_order"
                        type="number"
                        min="0"
                        max="9999"
                        value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                        class="mt-1 block w-full"
                    />
                    <p class="mt-2 text-xs text-chocolate/70">Número menor aparece primero en la landing.</p>
                    <x-input-error for="sort_order" class="mt-2" />
                </div>

                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-3 rounded-xl border border-espresso/10 bg-cream/40 px-4 py-3 text-sm text-espresso">
                        <input type="hidden" name="is_active" value="0">
                        <x-checkbox name="is_active" value="1" :checked="old('is_active', $category->is_active ?? true)" />
                        <span>Mostrar categoría en la tienda</span>
                    </label>
                </div>
            </div>

            <div class="max-w-xl">
                <x-label for="image" value="Imagen de la categoría" />
                <input
                    id="image"
                    name="image"
                    type="file"
                    accept="image/png,image/jpeg,image/webp"
                    class="mt-1 block w-full text-sm text-chocolate/80 file:mr-4 file:rounded-full file:border-0 file:bg-espresso file:px-4 file:py-2 file:text-xs file:font-semibold file:uppercase file:tracking-widest file:text-cream hover:file:bg-chocolate"
                />
                <p class="mt-2 text-xs text-chocolate/70">JPG, PNG o WEBP. Máximo 2 MB.</p>
                <x-input-error for="image" class="mt-2" />

                @if ($isEdit && $category->image)
                    <div class="mt-4 flex items-center gap-4">
                        <div class="h-20 w-20 overflow-hidden rounded-xl bg-cream">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="h-full w-full object-cover">
                        </div>
                        <label class="flex items-center gap-2 text-sm text-chocolate">
                            <input type="hidden" name="remove_image" value="0">
                            <x-checkbox name="remove_image" value="1" :checked="old('remove_image', false)" />
                            <span>Eliminar imagen actual</span>
                        </label>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3">
        <x-admin.button-link variant="secondary" :href="route('admin.categories.index')">
            Cancelar
        </x-admin.button-link>

        <x-button>
            {{ $isEdit ? 'Guardar cambios' : 'Crear categoría' }}
        </x-button>
    </div>
</form>
