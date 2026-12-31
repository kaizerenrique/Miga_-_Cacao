<div>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="max-w-2xl">
            <p class="text-[0.68rem] font-bold uppercase tracking-[0.24em] text-cacao">Cuenta</p>
            <h2 class="mt-2 font-display text-2xl font-semibold text-espresso">Direcciones de entrega</h2>
            <p class="mt-1 text-sm text-chocolate/70">
                Guarda tus direcciones para reutilizarlas al momento de finalizar una compra.
            </p>
        </div>

        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-espresso px-5 py-2.5 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-cream transition hover:bg-caramel hover:text-espresso focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel"
        >
            Agregar dirección
        </button>
    </div>

    @if ($statusMessage)
        <div role="status" class="mt-5 rounded-2xl border border-cacao/20 bg-cacao/10 px-5 py-4 text-sm font-medium text-cacao">
            {{ $statusMessage }}
        </div>
    @endif

    <div class="mt-6 space-y-4">
        @forelse ($this->addresses as $address)
            @php
                $summary = $address->summary();
            @endphp

            <article
                wire:key="customer-address-{{ $address->id }}"
                class="rounded-2xl border border-espresso/10 bg-ivory p-5 shadow-card sm:p-6"
            >
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-display text-lg font-semibold text-espresso">{{ $address->displayLabel() }}</p>

                            @if ($address->is_default)
                                <span class="rounded-full bg-gold/25 px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.14em] text-chocolate">
                                    Principal
                                </span>
                            @endif
                        </div>

                        <p class="mt-2 text-sm leading-relaxed text-chocolate/80">{{ $summary['formatted'] }}</p>

                        @if ($summary['reference'])
                            <p class="mt-1 text-xs leading-relaxed text-chocolate/65">
                                <span class="font-semibold text-cacao">Referencia:</span> {{ $summary['reference'] }}
                            </p>
                        @endif
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        @unless ($address->is_default)
                            <button
                                type="button"
                                wire:click="setDefault({{ $address->id }})"
                                class="inline-flex items-center rounded-md border border-cacao/30 bg-ivory px-3 py-2 text-[0.65rem] font-semibold uppercase tracking-widest text-chocolate transition hover:bg-cream/50 focus:outline-none focus:ring-2 focus:ring-caramel focus:ring-offset-2"
                            >
                                Predeterminar
                            </button>
                        @endunless

                        <button
                            type="button"
                            wire:click="openEdit({{ $address->id }})"
                            class="inline-flex items-center rounded-md border border-cacao/30 bg-ivory px-3 py-2 text-[0.65rem] font-semibold uppercase tracking-widest text-chocolate transition hover:bg-cream/50 focus:outline-none focus:ring-2 focus:ring-caramel focus:ring-offset-2"
                        >
                            Editar
                        </button>

                        <button
                            type="button"
                            wire:click="delete({{ $address->id }})"
                            wire:confirm="¿Eliminar esta dirección? Esta acción no se puede deshacer."
                            class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-[0.65rem] font-semibold uppercase tracking-widest text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                        >
                            Eliminar
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-espresso/15 bg-cream/40 px-6 py-10 text-center">
                <p class="font-display text-xl font-semibold text-espresso">Aún no tienes direcciones guardadas</p>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-chocolate/70">
                    Agrega tu primera dirección para que el checkout de delivery sea más rápido.
                </p>
                <button
                    type="button"
                    wire:click="openCreate"
                    class="mt-5 inline-flex items-center justify-center rounded-full border border-espresso/25 px-5 py-2.5 text-[0.7rem] font-bold uppercase tracking-[0.16em] text-espresso transition hover:border-caramel hover:bg-ivory hover:text-cacao"
                >
                    Agregar mi primera dirección
                </button>
            </div>
        @endforelse
    </div>

    @if ($showForm)
        <div
            class="fixed inset-0 z-[70] flex items-start justify-center overflow-y-auto bg-espresso/70 px-4 py-8 backdrop-blur-sm sm:items-center"
            role="dialog"
            aria-modal="true"
            aria-labelledby="address-form-title"
            x-data
            x-on:keydown.escape.window="$wire.closeForm()"
            x-on:click.self="$wire.closeForm()"
        >
            <div class="w-full max-w-2xl rounded-3xl bg-ivory p-6 shadow-soft sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[0.68rem] font-bold uppercase tracking-[0.24em] text-cacao">Direcciones de entrega</p>
                        <h3 id="address-form-title" class="mt-2 font-display text-2xl font-semibold text-espresso">
                            {{ $editingId ? 'Editar dirección' : 'Agregar dirección' }}
                        </h3>
                    </div>

                    <button
                        type="button"
                        wire:click="closeForm"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-espresso/15 text-espresso transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel"
                        aria-label="Cerrar"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="mt-6 space-y-6">
                    <div>
                        <x-label for="address_label" value="Alias (opcional)" />
                        <x-input
                            id="address_label"
                            type="text"
                            wire:model="label"
                            class="mt-1 block w-full"
                            maxlength="100"
                            placeholder="Ej. Casa, Oficina"
                        />
                        <x-input-error for="label" class="mt-2" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <x-label for="address_estado" value="Estado" />
                            <select
                                id="address_estado"
                                wire:model.live="estadoId"
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                            >
                                <option value="">Selecciona un estado</option>
                                @foreach ($this->estados as $estado)
                                    <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                                @endforeach
                            </select>
                            <x-input-error for="estadoId" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="address_municipio" value="Municipio" />
                            <select
                                id="address_municipio"
                                wire:model.live="municipioId"
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel disabled:bg-cream/50 disabled:text-chocolate/50"
                                @disabled(blank($estadoId))
                            >
                                <option value="">Selecciona un municipio</option>
                                @foreach ($this->municipios as $municipio)
                                    <option value="{{ $municipio->id }}">{{ $municipio->nombre }}</option>
                                @endforeach
                            </select>
                            @if (blank($estadoId))
                                <p class="mt-2 text-xs text-chocolate/60">Selecciona primero un estado.</p>
                            @endif
                            <x-input-error for="municipioId" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="address_parroquia" value="Parroquia (opcional)" />
                            <select
                                id="address_parroquia"
                                wire:model.live="parroquiaId"
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel disabled:bg-cream/50 disabled:text-chocolate/50"
                                @disabled(blank($municipioId))
                            >
                                <option value="">Selecciona una parroquia</option>
                                @foreach ($this->parroquias as $parroquia)
                                    <option value="{{ $parroquia->id }}">{{ $parroquia->nombre }}</option>
                                @endforeach
                            </select>
                            @if (blank($municipioId))
                                <p class="mt-2 text-xs text-chocolate/60">Selecciona primero un municipio.</p>
                            @endif
                            <x-input-error for="parroquiaId" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="address_ciudad" value="Ciudad (opcional)" />
                            <select
                                id="address_ciudad"
                                wire:model.live="ciudadId"
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel disabled:bg-cream/50 disabled:text-chocolate/50"
                                @disabled(blank($estadoId))
                            >
                                <option value="">Selecciona una ciudad</option>
                                @foreach ($this->ciudades as $ciudad)
                                    <option value="{{ $ciudad->id }}">{{ $ciudad->nombre }}</option>
                                @endforeach
                            </select>
                            <x-input-error for="ciudadId" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-label for="address_line" value="Dirección" />
                        <x-input
                            id="address_line"
                            type="text"
                            wire:model="addressLine"
                            class="mt-1 block w-full"
                            maxlength="255"
                            placeholder="Calle, edificio, piso, local..."
                        />
                        <x-input-error for="addressLine" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="address_reference" value="Punto de referencia (opcional)" />
                        <textarea
                            id="address_reference"
                            wire:model="addressReference"
                            rows="2"
                            maxlength="500"
                            class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                            placeholder="Frente a la plaza, al lado de..."
                        ></textarea>
                        <x-input-error for="addressReference" class="mt-2" />
                    </div>

                    <label class="flex items-center gap-3 rounded-xl border border-espresso/10 bg-cream/40 px-4 py-3 text-sm text-espresso">
                        <x-checkbox wire:model="isDefault" />
                        <span>Usar como dirección principal</span>
                    </label>
                    <x-input-error for="isDefault" class="mt-2" />

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-espresso/10 pt-6">
                        <button
                            type="button"
                            wire:click="closeForm"
                            class="inline-flex items-center justify-center rounded-md border border-cacao/30 bg-ivory px-4 py-2 text-xs font-semibold uppercase tracking-widest text-chocolate shadow-sm transition hover:bg-cream/50 focus:outline-none focus:ring-2 focus:ring-caramel focus:ring-offset-2"
                        >
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-espresso px-4 py-2 text-xs font-semibold uppercase tracking-widest text-cream shadow-card transition hover:bg-chocolate focus:outline-none focus:ring-2 focus:ring-caramel focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                            wire:loading.attr="disabled"
                            wire:target="save"
                        >
                            <span wire:loading.remove wire:target="save">Guardar dirección</span>
                            <span wire:loading wire:target="save">Guardando...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
