@php
    $isEdit = $product->exists;
@endphp

<x-validation-errors class="mb-6" />

@if ($categories->isEmpty())
    <div class="rounded-2xl border border-gold/40 bg-gold/10 px-5 py-4 text-sm text-chocolate">
        Debes crear al menos una categoría antes de registrar productos.
        @can('categories.create')
            <a href="{{ route('admin.categories.create') }}" class="font-semibold text-cacao underline decoration-caramel decoration-2 underline-offset-4 hover:text-caramel">
                Crear categoría
            </a>
        @endcan
    </div>
@endif

<form
    method="POST"
    action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
    enctype="multipart/form-data"
    class="space-y-8"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
        <div class="border-b border-espresso/10 pb-4">
            <h3 class="font-display text-xl font-semibold text-espresso">Datos del producto</h3>
            <p class="mt-1 text-sm text-chocolate/70">El identificador (slug) se genera automáticamente a partir del nombre.</p>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div>
                <x-label for="name" value="Nombre del producto" />
                <x-input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $product->name) }}"
                    class="mt-1 block w-full"
                    required
                    autofocus
                    autocomplete="off"
                />
                <x-input-error for="name" class="mt-2" />
            </div>

            <div>
                <x-label for="category_id" value="Categoría" />
                <select
                    id="category_id"
                    name="category_id"
                    class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                    required
                >
                    <option value="" disabled @selected(old('category_id', $product->category_id) === null)>Selecciona una categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error for="category_id" class="mt-2" />
            </div>

            <div>
                <x-label for="type" value="Tipo de producto" />
                <select
                    id="type"
                    name="type"
                    class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                    required
                >
                    @foreach ($productTypes ?? \App\Models\Product::TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $product->type ?? \App\Models\Product::TYPE_INSUMO) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-2 text-xs text-chocolate/70">«Insumo» controla stock. «Por encargo» se elabora a pedido y no descuenta inventario.</p>
                <x-input-error for="type" class="mt-2" />
            </div>

            <div>
                <x-label for="unit" value="Presentación (opcional)" />
                <x-input
                    id="unit"
                    name="unit"
                    type="text"
                    maxlength="50"
                    value="{{ old('unit', $product->unit) }}"
                    class="mt-1 block w-full"
                    placeholder="Ej. 1 kg, 500 g, unidad, porción"
                />
                <x-input-error for="unit" class="mt-2" />
            </div>

            <div class="grid gap-5 sm:col-span-2 sm:grid-cols-3">
                <div>
                    <x-label for="price" value="Precio" />
                    <x-input
                        id="price"
                        name="price"
                        type="number"
                        step="0.01"
                        min="0"
                        max="999999.99"
                        value="{{ old('price', $product->price ?? '0.00') }}"
                        class="mt-1 block w-full"
                        required
                    />
                    <p class="mt-2 text-xs text-chocolate/70">En dólares (USD); se muestra en bolívares según la tasa del BCV.</p>
                    <x-input-error for="price" class="mt-2" />
                </div>

                <div>
                    <x-label for="stock" value="Stock disponible" />
                    <x-input
                        id="stock"
                        name="stock"
                        type="number"
                        min="0"
                        max="999999"
                        value="{{ old('stock', $product->stock ?? 0) }}"
                        class="mt-1 block w-full"
                    />
                    <p class="mt-2 text-xs text-chocolate/70">Unidades disponibles. Solo aplica a productos tipo insumo.</p>
                    <x-input-error for="stock" class="mt-2" />
                </div>

                <div>
                    <x-label for="sort_order" value="Orden de aparición" />
                    <x-input
                        id="sort_order"
                        name="sort_order"
                        type="number"
                        min="0"
                        max="9999"
                        value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                        class="mt-1 block w-full"
                    />
                    <p class="mt-2 text-xs text-chocolate/70">Número menor aparece primero.</p>
                    <x-input-error for="sort_order" class="mt-2" />
                </div>
            </div>

            <div class="sm:col-span-2">
                <x-label for="short_description" value="Descripción corta" />
                <x-input
                    id="short_description"
                    name="short_description"
                    type="text"
                    maxlength="255"
                    value="{{ old('short_description', $product->short_description) }}"
                    class="mt-1 block w-full"
                    placeholder="Se muestra en las tarjetas de la landing."
                />
                <x-input-error for="short_description" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-label for="description" value="Descripción completa (opcional)" />
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                >{{ old('description', $product->description) }}</textarea>
                <x-input-error for="description" class="mt-2" />
            </div>

            <div class="flex flex-wrap items-end gap-4 sm:col-span-2">
                <label class="flex items-center gap-3 rounded-xl border border-espresso/10 bg-cream/40 px-4 py-3 text-sm text-espresso">
                    <input type="hidden" name="is_active" value="0">
                    <x-checkbox name="is_active" value="1" :checked="old('is_active', $product->is_active ?? true)" />
                    <span>Activo en la tienda</span>
                </label>

                <label class="flex items-center gap-3 rounded-xl border border-espresso/10 bg-cream/40 px-4 py-3 text-sm text-espresso">
                    <input type="hidden" name="is_featured" value="0">
                    <x-checkbox name="is_featured" value="1" :checked="old('is_featured', $product->is_featured ?? false)" />
                    <span>Destacar en la landing</span>
                </label>
            </div>

            <div class="sm:col-span-2">
                <x-label for="image" value="Imagen del producto" />
                <input
                    id="image"
                    name="image"
                    type="file"
                    accept="image/png,image/jpeg,image/webp"
                    class="mt-1 block w-full text-sm text-chocolate/80 file:mr-4 file:rounded-full file:border-0 file:bg-espresso file:px-4 file:py-2 file:text-xs file:font-semibold file:uppercase file:tracking-widest file:text-cream hover:file:bg-chocolate"
                />
                <p class="mt-2 text-xs text-chocolate/70">JPG, PNG o WEBP. Máximo 2 MB.</p>
                <x-input-error for="image" class="mt-2" />

                @if ($isEdit && $product->image)
                    <div class="mt-4 flex items-center gap-4">
                        <div class="h-20 w-20 overflow-hidden rounded-xl bg-cream">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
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
        <x-admin.button-link variant="secondary" :href="route('admin.products.index')">
            Cancelar
        </x-admin.button-link>

        <x-button :disabled="$categories->isEmpty()">
            {{ $isEdit ? 'Guardar cambios' : 'Crear producto' }}
        </x-button>
    </div>
</form>
