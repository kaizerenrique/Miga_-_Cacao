<div class="space-y-8">
    @if ($statusMessage)
        <div role="status" class="rounded-2xl border border-cacao/20 bg-cacao/10 px-5 py-4 text-sm font-medium text-cacao">
            {{ $statusMessage }}
        </div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
        <div class="flex flex-col gap-4 border-b border-espresso/10 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div class="flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                    </svg>
                </span>
                <div>
                    <h3 class="font-display text-2xl font-semibold text-espresso">Pago Móvil</h3>
                    <p class="mt-1 text-sm text-chocolate/70">Registra una o varias cuentas para recibir pagos por Pago Móvil.</p>
                </div>
            </div>

            @can('payments.create')
                <x-button type="button" wire:click="openCreate('pago_movil')">Agregar Pago Móvil</x-button>
            @endcan
        </div>

        <div class="space-y-4 p-6 sm:p-8">
            @forelse ($this->pagoMovilMethods as $method)
                @php
                    $config = $method->config ?? [];
                @endphp

                <div wire:key="pago-movil-{{ $method->id }}" class="rounded-xl border border-espresso/10 bg-cream/30 p-4 sm:p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-medium text-espresso">{{ $method->displayLabel() }}</p>

                                @if ($method->is_active)
                                    <span class="rounded-full bg-cacao/10 px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-cacao">Activo</span>
                                @else
                                    <span class="rounded-full bg-cream px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-chocolate/60">Inactivo</span>
                                @endif
                            </div>

                            <dl class="mt-3 grid gap-x-6 gap-y-1.5 text-xs text-chocolate/75 sm:grid-cols-2">
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Banco:</dt>
                                    <dd>{{ $this->bankName($config['bank_code'] ?? null) }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Teléfono:</dt>
                                    <dd class="font-mono">{{ ($config['phone_prefix'] ?? '').'-'.($config['phone_number'] ?? '') }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Documento:</dt>
                                    <dd>
                                        {{ \App\Support\PaymentMethods::documentTypeLabel($config['document_type'] ?? '') }}
                                        {{ $config['document_number'] ?? '' }}
                                    </dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Titular:</dt>
                                    <dd>{{ $config['holder_name'] ?? '—' }}</dd>
                                </div>
                            </dl>

                            @if ($method->instructions)
                                <p class="mt-3 text-xs leading-relaxed text-chocolate/65">{{ $method->instructions }}</p>
                            @endif
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-2">
                            @can('payments.edit')
                                <x-secondary-button type="button" wire:click="openEdit({{ $method->id }})">Editar</x-secondary-button>
                            @endcan

                            @can('payments.delete')
                                <x-danger-button
                                    type="button"
                                    wire:click="deleteMethod({{ $method->id }})"
                                    wire:confirm="¿Eliminar este Pago Móvil? Esta acción no se puede deshacer."
                                >
                                    Eliminar
                                </x-danger-button>
                            @endcan
                        </div>
                    </div>
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-espresso/15 bg-cream/40 px-5 py-8 text-center text-sm text-chocolate/70">
                    Aún no has registrado cuentas de Pago Móvil.
                </p>
            @endforelse
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
        <div class="flex flex-col gap-4 border-b border-espresso/10 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div class="flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                </span>
                <div>
                    <h3 class="font-display text-2xl font-semibold text-espresso">Transferencia bancaria</h3>
                    <p class="mt-1 text-sm text-chocolate/70">Registra cuentas nacionales para recibir transferencias.</p>
                </div>
            </div>

            @can('payments.create')
                <x-button type="button" wire:click="openCreate('transferencia')">Agregar transferencia</x-button>
            @endcan
        </div>

        <div class="space-y-4 p-6 sm:p-8">
            @forelse ($this->transferMethods as $method)
                @php
                    $config = $method->config ?? [];
                @endphp

                <div wire:key="transferencia-{{ $method->id }}" class="rounded-xl border border-espresso/10 bg-cream/30 p-4 sm:p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-medium text-espresso">{{ $method->displayLabel() }}</p>

                                @if ($method->is_active)
                                    <span class="rounded-full bg-cacao/10 px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-cacao">Activo</span>
                                @else
                                    <span class="rounded-full bg-cream px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-chocolate/60">Inactivo</span>
                                @endif
                            </div>

                            <dl class="mt-3 grid gap-x-6 gap-y-1.5 text-xs text-chocolate/75 sm:grid-cols-2">
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Banco:</dt>
                                    <dd>{{ $this->bankName($config['bank_code'] ?? null) }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Cuenta:</dt>
                                    <dd class="font-mono">{{ $config['account_number'] ?? '—' }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Documento:</dt>
                                    <dd>
                                        {{ \App\Support\PaymentMethods::documentTypeLabel($config['document_type'] ?? '') }}
                                        {{ $config['document_number'] ?? '' }}
                                    </dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Titular:</dt>
                                    <dd>{{ $config['holder_name'] ?? '—' }}</dd>
                                </div>
                            </dl>

                            @if ($method->instructions)
                                <p class="mt-3 text-xs leading-relaxed text-chocolate/65">{{ $method->instructions }}</p>
                            @endif
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-2">
                            @can('payments.edit')
                                <x-secondary-button type="button" wire:click="openEdit({{ $method->id }})">Editar</x-secondary-button>
                            @endcan

                            @can('payments.delete')
                                <x-danger-button
                                    type="button"
                                    wire:click="deleteMethod({{ $method->id }})"
                                    wire:confirm="¿Eliminar esta cuenta de transferencia? Esta acción no se puede deshacer."
                                >
                                    Eliminar
                                </x-danger-button>
                            @endcan
                        </div>
                    </div>
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-espresso/15 bg-cream/40 px-5 py-8 text-center text-sm text-chocolate/70">
                    Aún no has registrado cuentas de transferencia.
                </p>
            @endforelse
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="flex flex-col overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
            <div class="flex items-start gap-4 border-b border-espresso/10 p-6 sm:p-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                </span>
                <div>
                    <h3 class="font-display text-2xl font-semibold text-espresso">PayPal</h3>
                    <p class="mt-1 text-sm text-chocolate/70">Datos y credenciales para pagos internacionales.</p>
                </div>
            </div>

            <div class="flex flex-1 flex-col p-6 sm:p-8">
                @php
                    $paypal = $this->paypalMethod;
                @endphp

                @if ($paypal)
                    @php
                        $paypalConfig = $paypal->config ?? [];
                    @endphp

                    <div class="flex flex-wrap items-center gap-2">
                        <p class="font-medium text-espresso">{{ $paypal->displayLabel() }}</p>
                        @if ($paypal->is_active)
                            <span class="rounded-full bg-cacao/10 px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-cacao">Activo</span>
                        @else
                            <span class="rounded-full bg-cream px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-chocolate/60">Inactivo</span>
                        @endif
                    </div>

                    <dl class="mt-4 space-y-2 text-xs text-chocolate/75">
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Correo:</dt>
                            <dd>{{ $paypalConfig['email'] ?? '—' }}</dd>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Modo:</dt>
                            <dd>{{ ($paypalConfig['mode'] ?? 'sandbox') === 'live' ? 'Producción' : 'Sandbox' }}</dd>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Credenciales API:</dt>
                            <dd>{{ filled($paypalConfig['client_id'] ?? null) && filled($paypalConfig['client_secret'] ?? null) ? 'Configuradas' : 'Sin configurar' }}</dd>
                        </div>
                    </dl>

                    @if ($paypal->instructions)
                        <p class="mt-3 text-xs leading-relaxed text-chocolate/65">{{ $paypal->instructions }}</p>
                    @endif

                    <div class="mt-auto flex flex-wrap items-center gap-2 pt-6">
                        @can('payments.edit')
                            <x-secondary-button type="button" wire:click="openEdit({{ $paypal->id }})">Editar configuración</x-secondary-button>
                        @endcan

                        @can('payments.delete')
                            <x-danger-button
                                type="button"
                                wire:click="deleteMethod({{ $paypal->id }})"
                                wire:confirm="¿Eliminar la configuración de PayPal? Esta acción no se puede deshacer."
                            >
                                Eliminar
                            </x-danger-button>
                        @endcan
                    </div>
                @else
                    <p class="text-sm leading-relaxed text-chocolate/70">
                        Sin configurar. Agrega tu correo de PayPal y las credenciales para dejarlo listo cuando integremos el checkout.
                    </p>

                    <div class="mt-auto pt-6">
                        @can('payments.create')
                            <x-button type="button" wire:click="openCreate('paypal')">Configurar PayPal</x-button>
                        @endcan
                    </div>
                @endif
            </div>
        </section>

        <section class="flex flex-col overflow-hidden rounded-2xl border border-espresso/10 bg-ivory shadow-card">
            <div class="flex items-start gap-4 border-b border-espresso/10 p-6 sm:p-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-cream text-cacao">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <div>
                    <h3 class="font-display text-2xl font-semibold text-espresso">Binance</h3>
                    <p class="mt-1 text-sm text-chocolate/70">Datos para pagos con Binance Pay.</p>
                </div>
            </div>

            <div class="flex flex-1 flex-col p-6 sm:p-8">
                @php
                    $binance = $this->binanceMethod;
                @endphp

                @if ($binance)
                    @php
                        $binanceConfig = $binance->config ?? [];
                    @endphp

                    <div class="flex flex-wrap items-center gap-2">
                        <p class="font-medium text-espresso">{{ $binance->displayLabel() }}</p>
                        @if ($binance->is_active)
                            <span class="rounded-full bg-cacao/10 px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-cacao">Activo</span>
                        @else
                            <span class="rounded-full bg-cream px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-chocolate/60">Inactivo</span>
                        @endif
                    </div>

                    <dl class="mt-4 space-y-2 text-xs text-chocolate/75">
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Pay ID / correo:</dt>
                            <dd>{{ $binanceConfig['pay_id'] ?? '—' }}</dd>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Destinatario:</dt>
                            <dd>{{ $binanceConfig['recipient_name'] ?? '—' }}</dd>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <dt class="font-semibold text-cacao">Credenciales API:</dt>
                            <dd>{{ filled($binanceConfig['api_key'] ?? null) && filled($binanceConfig['api_secret'] ?? null) ? 'Configuradas' : 'Sin configurar' }}</dd>
                        </div>
                    </dl>

                    @if ($binance->instructions)
                        <p class="mt-3 text-xs leading-relaxed text-chocolate/65">{{ $binance->instructions }}</p>
                    @endif

                    <div class="mt-auto flex flex-wrap items-center gap-2 pt-6">
                        @can('payments.edit')
                            <x-secondary-button type="button" wire:click="openEdit({{ $binance->id }})">Editar configuración</x-secondary-button>
                        @endcan

                        @can('payments.delete')
                            <x-danger-button
                                type="button"
                                wire:click="deleteMethod({{ $binance->id }})"
                                wire:confirm="¿Eliminar la configuración de Binance? Esta acción no se puede deshacer."
                            >
                                Eliminar
                            </x-danger-button>
                        @endcan
                    </div>
                @else
                    <p class="text-sm leading-relaxed text-chocolate/70">
                        Sin configurar. Registra tu Pay ID o correo para recibir pagos con Binance Pay.
                    </p>

                    <div class="mt-auto pt-6">
                        @can('payments.create')
                            <x-button type="button" wire:click="openCreate('binance')">Configurar Binance</x-button>
                        @endcan
                    </div>
                @endif
            </div>
        </section>
    </div>

    @if ($showModal)
        <div
            class="fixed inset-0 z-[70] flex items-start justify-center overflow-y-auto bg-espresso/70 px-4 py-8 backdrop-blur-sm sm:items-center"
            role="dialog"
            aria-modal="true"
            aria-labelledby="payment-modal-title"
            x-data
            x-on:keydown.escape.window="$wire.closeModal()"
            x-on:click.self="$wire.closeModal()"
        >
            <div class="w-full max-w-2xl rounded-3xl bg-ivory p-6 shadow-soft sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[0.68rem] font-bold uppercase tracking-[0.24em] text-cacao">Pasarelas de pago</p>
                        <h3 id="payment-modal-title" class="mt-2 font-display text-2xl font-semibold text-espresso">
                            {{ $this->modalTitle() }}
                        </h3>
                    </div>

                    <button
                        type="button"
                        wire:click="closeModal"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-espresso/15 text-espresso transition hover:border-caramel hover:text-cacao focus:outline-none focus-visible:ring-2 focus-visible:ring-caramel"
                        aria-label="Cerrar"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="mt-6 space-y-6">
                    @if (in_array($type, [\App\Models\PaymentMethod::TYPE_PAGO_MOVIL, \App\Models\PaymentMethod::TYPE_TRANSFER], true))
                        <div>
                            <x-label for="bank_code" value="Banco" />
                            <select
                                id="bank_code"
                                wire:model="bankCode"
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                                required
                            >
                                <option value="">Selecciona un banco</option>
                                @foreach ($this->bancos as $banco)
                                    <option value="{{ $banco->codigo }}">{{ $banco->codigo }} — {{ $banco->nombre }}</option>
                                @endforeach
                            </select>
                            <x-input-error for="bankCode" class="mt-2" />
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <x-label for="document_type" value="Tipo de documento" />
                                <select
                                    id="document_type"
                                    wire:model="documentType"
                                    class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                                    required
                                >
                                    @foreach (\App\Support\PaymentMethods::DOCUMENT_TYPES as $value => $documentLabel)
                                        <option value="{{ $value }}">{{ $documentLabel }}</option>
                                    @endforeach
                                </select>
                                <x-input-error for="documentType" class="mt-2" />
                            </div>

                            <div>
                                <x-label for="document_number" value="Número de documento" />
                                <x-input
                                    id="document_number"
                                    type="text"
                                    wire:model="documentNumber"
                                    class="mt-1 block w-full"
                                    maxlength="20"
                                    placeholder="V-12345678 / J-12345678-9"
                                    required
                                />
                                <x-input-error for="documentNumber" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-label for="holder_name" value="Nombre del titular" />
                            <x-input
                                id="holder_name"
                                type="text"
                                wire:model="holderName"
                                class="mt-1 block w-full"
                                maxlength="255"
                                placeholder="Nombre de la persona o entidad"
                                required
                            />
                            <x-input-error for="holderName" class="mt-2" />
                        </div>
                    @endif

                    @if ($type === \App\Models\PaymentMethod::TYPE_PAGO_MOVIL)
                        <div>
                            <x-label for="phone_prefix" value="Teléfono celular" />
                            <div class="mt-1 grid max-w-md grid-cols-[8rem_1fr] gap-3">
                                <div>
                                    <label for="phone_prefix" class="sr-only">Prefijo del operador</label>
                                    <select
                                        id="phone_prefix"
                                        wire:model="phonePrefix"
                                        class="block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                                        required
                                    >
                                        @foreach (\App\Models\PhoneNumber::PREFIXES as $prefix)
                                            <option value="{{ $prefix }}">{{ $prefix }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="phone_number" class="sr-only">Número de teléfono</label>
                                    <x-input
                                        id="phone_number"
                                        type="tel"
                                        wire:model="phoneNumber"
                                        class="block w-full"
                                        inputmode="numeric"
                                        maxlength="7"
                                        placeholder="1234567"
                                        required
                                    />
                                </div>
                            </div>
                            <p class="mt-2 text-xs text-chocolate/70">Prefijo del operador y 7 dígitos del número.</p>
                            <x-input-error for="phonePrefix" class="mt-2" />
                            <x-input-error for="phoneNumber" class="mt-2" />
                        </div>
                    @endif

                    @if ($type === \App\Models\PaymentMethod::TYPE_TRANSFER)
                        <div>
                            <x-label for="account_number" value="Número de cuenta" />
                            <x-input
                                id="account_number"
                                type="text"
                                wire:model="accountNumber"
                                class="mt-1 block w-full font-mono"
                                inputmode="numeric"
                                maxlength="20"
                                placeholder="20 dígitos"
                                required
                            />
                            <p class="mt-2 text-xs text-chocolate/70">Cuenta de 20 dígitos de la entidad bancaria.</p>
                            <x-input-error for="accountNumber" class="mt-2" />
                        </div>
                    @endif

                    @if ($type === \App\Models\PaymentMethod::TYPE_PAYPAL)
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <x-label for="paypal_email" value="Correo de PayPal" />
                                <x-input
                                    id="paypal_email"
                                    type="email"
                                    wire:model="paypalEmail"
                                    class="mt-1 block w-full"
                                    maxlength="255"
                                    placeholder="pagos@migaycacao.com"
                                    required
                                />
                                <x-input-error for="paypalEmail" class="mt-2" />
                            </div>

                            <div>
                                <x-label for="paypal_mode" value="Modo" />
                                <select
                                    id="paypal_mode"
                                    wire:model="paypalMode"
                                    class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                                    required
                                >
                                    <option value="sandbox">Sandbox (pruebas)</option>
                                    <option value="live">Producción</option>
                                </select>
                                <x-input-error for="paypalMode" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <x-label for="paypal_client_id" value="Client ID (opcional)" />
                                <x-input
                                    id="paypal_client_id"
                                    type="text"
                                    wire:model="paypalClientId"
                                    class="mt-1 block w-full font-mono"
                                    maxlength="255"
                                    autocomplete="off"
                                />
                                <x-input-error for="paypalClientId" class="mt-2" />
                            </div>

                            <div>
                                <x-label for="paypal_client_secret" value="Client Secret (opcional)" />
                                <x-input
                                    id="paypal_client_secret"
                                    type="password"
                                    wire:model="paypalClientSecret"
                                    class="mt-1 block w-full font-mono"
                                    maxlength="500"
                                    autocomplete="new-password"
                                    placeholder="{{ $hasPaypalClientSecret ? '•••••••• (dejar vacío para conservar)' : 'Client Secret' }}"
                                />
                                <p class="mt-2 text-xs text-chocolate/70">Se guarda cifrado y no se muestra nuevamente.</p>
                                <x-input-error for="paypalClientSecret" class="mt-2" />
                            </div>
                        </div>
                    @endif

                    @if ($type === \App\Models\PaymentMethod::TYPE_BINANCE)
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <x-label for="binance_pay_id" value="Pay ID o correo de Binance" />
                                <x-input
                                    id="binance_pay_id"
                                    type="text"
                                    wire:model="binancePayId"
                                    class="mt-1 block w-full"
                                    maxlength="255"
                                    placeholder="123456789 o correo"
                                    required
                                />
                                <x-input-error for="binancePayId" class="mt-2" />
                            </div>

                            <div>
                                <x-label for="binance_recipient_name" value="Destinatario (opcional)" />
                                <x-input
                                    id="binance_recipient_name"
                                    type="text"
                                    wire:model="binanceRecipientName"
                                    class="mt-1 block w-full"
                                    maxlength="255"
                                    placeholder="Nombre de la cuenta"
                                />
                                <x-input-error for="binanceRecipientName" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <x-label for="binance_api_key" value="API Key (opcional)" />
                                <x-input
                                    id="binance_api_key"
                                    type="text"
                                    wire:model="binanceApiKey"
                                    class="mt-1 block w-full font-mono"
                                    maxlength="500"
                                    autocomplete="off"
                                />
                                <x-input-error for="binanceApiKey" class="mt-2" />
                            </div>

                            <div>
                                <x-label for="binance_api_secret" value="API Secret (opcional)" />
                                <x-input
                                    id="binance_api_secret"
                                    type="password"
                                    wire:model="binanceApiSecret"
                                    class="mt-1 block w-full font-mono"
                                    maxlength="500"
                                    autocomplete="new-password"
                                    placeholder="{{ $hasBinanceApiSecret ? '•••••••• (dejar vacío para conservar)' : 'API Secret' }}"
                                />
                                <p class="mt-2 text-xs text-chocolate/70">Se guarda cifrado y no se muestra nuevamente.</p>
                                <x-input-error for="binanceApiSecret" class="mt-2" />
                            </div>
                        </div>
                    @endif

                    <div class="border-t border-espresso/10 pt-6">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <x-label for="label" value="Alias (opcional)" />
                                <x-input
                                    id="label"
                                    type="text"
                                    wire:model="label"
                                    class="mt-1 block w-full"
                                    maxlength="100"
                                    placeholder="Ej. Pago Móvil principal"
                                />
                                <x-input-error for="label" class="mt-2" />
                            </div>

                            <div>
                                <x-label for="sort_order" value="Orden" />
                                <x-input
                                    id="sort_order"
                                    type="number"
                                    wire:model="sortOrder"
                                    class="mt-1 block w-full"
                                    min="0"
                                    max="9999"
                                />
                                <x-input-error for="sortOrder" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-5">
                            <x-label for="instructions" value="Instrucciones para el cliente (opcional)" />
                            <textarea
                                id="instructions"
                                wire:model="instructions"
                                rows="3"
                                maxlength="1000"
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                                placeholder="Ej. Enviar comprobante por WhatsApp..."
                            ></textarea>
                            <x-input-error for="instructions" class="mt-2" />
                        </div>

                        <label class="mt-5 flex items-center gap-3 rounded-xl border border-espresso/10 bg-cream/40 px-4 py-3 text-sm text-espresso">
                            <x-checkbox wire:model="isActive" />
                            <span>Método de pago activo</span>
                        </label>
                        <x-input-error for="isActive" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-espresso/10 pt-6">
                        <x-secondary-button type="button" wire:click="closeModal">
                            Cancelar
                        </x-secondary-button>

                        <x-button wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">Guardar</span>
                            <span wire:loading wire:target="save">Guardando...</span>
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
