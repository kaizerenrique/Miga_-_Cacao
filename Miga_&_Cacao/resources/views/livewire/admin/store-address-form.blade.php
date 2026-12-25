<div>
    @if ($saved)
        <div role="status" class="mb-6 rounded-2xl border border-cacao/20 bg-cacao/10 px-5 py-4 text-sm font-medium text-cacao">
            Dirección de la tienda actualizada correctamente.
        </div>
    @endif

    <form wire:submit="save" class="space-y-8">
        <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
            <div class="border-b border-espresso/10 pb-4">
                <h3 class="font-display text-xl font-semibold text-espresso">Ubicación geográfica</h3>
                <p class="mt-1 text-sm text-chocolate/70">Selecciona estado, municipio, parroquia y ciudad de la tienda.</p>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <x-label for="estado_id" value="Estado" />
                    <select
                        id="estado_id"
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
                    <x-label for="municipio_id" value="Municipio" />
                    <select
                        id="municipio_id"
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
                    <x-label for="parroquia_id" value="Parroquia (opcional)" />
                    <select
                        id="parroquia_id"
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
                    @elseif ($this->parroquias->isEmpty())
                        <p class="mt-2 text-xs text-chocolate/60">Este municipio no tiene parroquias cargadas.</p>
                    @endif
                    <x-input-error for="parroquiaId" class="mt-2" />
                </div>

                <div>
                    <x-label for="ciudad_id" value="Ciudad (opcional)" />
                    <select
                        id="ciudad_id"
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
        </div>

        <div class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
            <div class="border-b border-espresso/10 pb-4">
                <h3 class="font-display text-xl font-semibold text-espresso">Dirección exacta</h3>
                <p class="mt-1 text-sm text-chocolate/70">Detalles que ayudarán a tus clientes a llegar a la tienda.</p>
            </div>

            <div class="mt-6 grid gap-5">
                <div>
                    <x-label for="address_line" value="Dirección" />
                    <x-input
                        id="address_line"
                        type="text"
                        wire:model="addressLine"
                        class="mt-1 block w-full"
                        maxlength="255"
                        placeholder="Av. Principal, edificio, local..."
                    />
                    <x-input-error for="addressLine" class="mt-2" />
                </div>

                <div>
                    <x-label for="address_reference" value="Punto de referencia (opcional)" />
                    <textarea
                        id="address_reference"
                        wire:model="addressReference"
                        rows="3"
                        maxlength="500"
                        class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                        placeholder="Frente a..., al lado de..."
                    ></textarea>
                    <x-input-error for="addressReference" class="mt-2" />
                </div>
            </div>
        </div>

        @if ($this->currentAddress['formatted'])
            <div class="rounded-2xl border border-gold/40 bg-gold/10 p-6">
                <p class="text-[0.68rem] font-bold uppercase tracking-[0.2em] text-cacao">Vista previa en la tienda</p>
                <p class="mt-2 font-display text-lg leading-snug text-espresso">{{ $this->currentAddress['formatted'] }}</p>
                @if ($this->currentAddress['reference'])
                    <p class="mt-1 text-xs text-chocolate/70">{{ $this->currentAddress['reference'] }}</p>
                @endif
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-end gap-3">
            <x-button wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">Guardar dirección</span>
                <span wire:loading wire:target="save">Guardando...</span>
            </x-button>
        </div>
    </form>
</div>
