@use('App\Models\Order')
@use('App\Models\PaymentMethod')
@use('App\Models\PhoneNumber')
@use('App\Support\Currency')
@use('App\Support\PaymentMethods')

<form wire:submit="placeOrder" class="grid gap-8 lg:grid-cols-[1.55fr_.95fr] lg:items-start lg:gap-10">
    <div class="space-y-6">
        <section class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
            <div class="flex items-start gap-3 border-b border-espresso/10 pb-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-espresso text-xs font-bold text-cream">1</span>
                <div>
                    <h2 class="font-display text-xl font-semibold text-espresso">Datos de contacto</h2>
                    <p class="mt-1 text-sm text-chocolate/70">Usaremos estos datos para coordinar tu pedido.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <x-label for="checkout-name" value="Nombre y apellido" />
                    <x-input
                        id="checkout-name"
                        type="text"
                        wire:model="customerName"
                        class="mt-1 block w-full"
                        maxlength="255"
                        required
                    />
                    <x-input-error for="customerName" class="mt-2" />
                </div>

                <div>
                    <x-label for="checkout-email" value="Correo electrónico" />
                    <x-input
                        id="checkout-email"
                        type="email"
                        wire:model="customerEmail"
                        class="mt-1 block w-full"
                        maxlength="255"
                        required
                    />
                    <x-input-error for="customerEmail" class="mt-2" />
                </div>

                <div class="sm:col-span-2">
                    <x-label for="checkout-phone-number" value="Teléfono de contacto" />
                    <div class="mt-1 grid max-w-md grid-cols-[8rem_1fr] gap-3">
                        <div>
                            <label for="checkout-phone-prefix" class="sr-only">Prefijo del operador</label>
                            <select
                                id="checkout-phone-prefix"
                                wire:model="phonePrefix"
                                class="block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                                required
                            >
                                @foreach (PhoneNumber::PREFIXES as $prefix)
                                    <option value="{{ $prefix }}">{{ $prefix }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="checkout-phone-number" class="sr-only">Número de teléfono</label>
                            <x-input
                                id="checkout-phone-number"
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
            </div>
        </section>

        <section class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
            <div class="flex items-start gap-3 border-b border-espresso/10 pb-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-espresso text-xs font-bold text-cream">2</span>
                <div>
                    <h2 class="font-display text-xl font-semibold text-espresso">Entrega</h2>
                    <p class="mt-1 text-sm text-chocolate/70">Elige cómo quieres recibir tu pedido.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach (Order::DELIVERY_TYPES as $value => $label)
                    <label
                        @class([
                            'flex cursor-pointer items-start gap-3 rounded-2xl border px-4 py-4 text-sm transition',
                            'border-espresso bg-espresso/5 ring-1 ring-espresso/20' => $deliveryType === $value,
                            'border-espresso/15 hover:border-caramel' => $deliveryType !== $value,
                        ])
                    >
                        <input
                            type="radio"
                            wire:model.live="deliveryType"
                            value="{{ $value }}"
                            class="mt-0.5 h-4 w-4 border-cacao/40 text-caramel focus:ring-caramel"
                        >
                        <span>
                            <span class="block font-semibold text-espresso">{{ $label }}</span>
                            <span class="mt-0.5 block text-xs leading-relaxed text-chocolate/65">
                                {{ $value === Order::DELIVERY_PICKUP
                                    ? 'Retiras en nuestra tienda coordinando previamente.'
                                    : 'Coordinamos la entrega por WhatsApp según tu zona.' }}
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
            <x-input-error for="deliveryType" class="mt-2" />

            @if ($deliveryType === Order::DELIVERY_PICKUP && ! empty($this->storeAddress['formatted']))
                <p class="mt-4 rounded-2xl border border-espresso/10 bg-cream/40 px-4 py-3 text-xs leading-relaxed text-chocolate/75">
                    <span class="font-semibold text-cacao">Retiro en:</span>
                    {{ $this->storeAddress['formatted'] }}
                    @if (! empty($this->storeAddress['reference']))
                        <span class="block">{{ $this->storeAddress['reference'] }}</span>
                    @endif
                </p>
            @endif

            @if ($deliveryType === Order::DELIVERY_COORDINATED)
                @php
                    $savedAddresses = $this->addresses;
                @endphp

                @if ($savedAddresses->isNotEmpty())
                    <div class="mt-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-cacao">
                                Mis direcciones guardadas
                            </p>
                            <a
                                href="{{ route('profile.show') }}#direcciones"
                                class="text-xs font-semibold text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel"
                            >
                                Administrar direcciones
                            </a>
                        </div>

                        @foreach ($savedAddresses as $address)
                            @php
                                $addressSummary = $address->summary();
                            @endphp

                            <label
                                wire:key="checkout-address-{{ $address->id }}"
                                @class([
                                    'flex cursor-pointer items-start gap-3 rounded-2xl border px-4 py-4 text-sm transition',
                                    'border-espresso bg-espresso/5 ring-1 ring-espresso/20' => (string) $selectedAddressId === (string) $address->id,
                                    'border-espresso/15 hover:border-caramel' => (string) $selectedAddressId !== (string) $address->id,
                                ])
                            >
                                <input
                                    type="radio"
                                    wire:model.live="selectedAddressId"
                                    value="{{ $address->id }}"
                                    class="mt-0.5 h-4 w-4 border-cacao/40 text-caramel focus:ring-caramel"
                                >
                                <span class="min-w-0 flex-1">
                                    <span class="flex flex-wrap items-center gap-2">
                                        <span class="font-semibold text-espresso">{{ $address->displayLabel() }}</span>
                                        @if ($address->is_default)
                                            <span class="rounded-full bg-gold/25 px-2.5 py-0.5 text-[0.6rem] font-bold uppercase tracking-[0.14em] text-chocolate">
                                                Principal
                                            </span>
                                        @endif
                                    </span>
                                    <span class="mt-1 block text-xs leading-relaxed text-chocolate/70">
                                        {{ $addressSummary['formatted'] }}
                                    </span>
                                    @if ($addressSummary['reference'])
                                        <span class="mt-0.5 block text-xs text-chocolate/60">
                                            Referencia: {{ $addressSummary['reference'] }}
                                        </span>
                                    @endif
                                </span>
                            </label>
                        @endforeach

                        <label
                            @class([
                                'flex cursor-pointer items-start gap-3 rounded-2xl border px-4 py-4 text-sm transition',
                                'border-espresso bg-espresso/5 ring-1 ring-espresso/20' => blank($selectedAddressId),
                                'border-espresso/15 hover:border-caramel' => filled($selectedAddressId),
                            ])
                        >
                            <input
                                type="radio"
                                wire:model.live="selectedAddressId"
                                value=""
                                class="mt-0.5 h-4 w-4 border-cacao/40 text-caramel focus:ring-caramel"
                            >
                            <span class="min-w-0 flex-1">
                                <span class="font-semibold text-espresso">Usar otra dirección</span>
                                <span class="mt-0.5 block text-xs leading-relaxed text-chocolate/65">
                                    Escribe una dirección distinta para este pedido.
                                </span>
                            </span>
                        </label>

                        <x-input-error for="selectedAddressId" class="mt-2" />
                    </div>
                @endif

                @if ($savedAddresses->isEmpty() || blank($selectedAddressId))
                    <div class="mt-5 space-y-5 rounded-2xl border border-espresso/10 bg-cream/40 p-5">
                        <div>
                            <x-label for="checkout-address" value="Dirección de entrega" />
                            <textarea
                                id="checkout-address"
                                wire:model="deliveryAddress"
                                rows="2"
                                maxlength="500"
                                required
                                class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                                placeholder="Calle, edificio, piso, local..."
                            ></textarea>
                            <x-input-error for="deliveryAddress" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="checkout-address-reference" value="Punto de referencia (opcional)" />
                            <x-input
                                id="checkout-address-reference"
                                type="text"
                                wire:model="deliveryReference"
                                class="mt-1 block w-full"
                                maxlength="500"
                                placeholder="Frente a la plaza, al lado de..."
                            />
                            <x-input-error for="deliveryReference" class="mt-2" />
                        </div>
                    </div>
                @endif
            @endif

            <div class="mt-5">
                <x-label for="checkout-notes" value="Notas para tu pedido (opcional)" />
                <textarea
                    id="checkout-notes"
                    wire:model="customerNotes"
                    rows="2"
                    maxlength="1000"
                    class="mt-1 block w-full rounded-md border-cacao/30 shadow-sm focus:border-caramel focus:ring-caramel"
                    placeholder="Ej. Detalles especiales, horario preferido de retiro..."
                ></textarea>
                <x-input-error for="customerNotes" class="mt-2" />
            </div>
        </section>

        <section class="rounded-2xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
            <div class="flex items-start gap-3 border-b border-espresso/10 pb-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-espresso text-xs font-bold text-cream">3</span>
                <div>
                    <h2 class="font-display text-xl font-semibold text-espresso">Método de pago</h2>
                    <p class="mt-1 text-sm text-chocolate/70">Realiza el pago con el método que prefieras y registra la referencia.</p>
                </div>
            </div>

            @if ($this->paymentMethods->isEmpty())
                <div class="mt-6 rounded-2xl border border-gold/40 bg-gold/10 px-5 py-4 text-sm text-chocolate">
                    Aún no hay métodos de pago activos. Contáctanos para coordinar tu pedido.
                </div>
            @else
                <div class="mt-6 space-y-3">
                    @foreach ($this->paymentMethods as $method)
                        <label
                            wire:key="payment-method-{{ $method->id }}"
                            @class([
                                'flex cursor-pointer items-start gap-3 rounded-2xl border px-4 py-4 text-sm transition',
                                'border-espresso bg-espresso/5 ring-1 ring-espresso/20' => (string) $paymentMethodId === (string) $method->id,
                                'border-espresso/15 hover:border-caramel' => (string) $paymentMethodId !== (string) $method->id,
                            ])
                        >
                            <input
                                type="radio"
                                wire:model.live="paymentMethodId"
                                value="{{ $method->id }}"
                                class="mt-0.5 h-4 w-4 border-cacao/40 text-caramel focus:ring-caramel"
                            >
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-espresso">{{ $method->displayLabel() }}</span>
                                    <span class="rounded-full bg-cream px-2.5 py-0.5 text-[0.6rem] font-bold uppercase tracking-[0.14em] text-cacao">
                                        {{ $method->typeLabel() }}
                                    </span>
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <x-input-error for="paymentMethodId" class="mt-2" />

                @php
                    $selectedMethod = $this->selectedPaymentMethod;
                @endphp

                @if ($selectedMethod)
                    @php
                        $config = $selectedMethod->publicConfig();
                        $documentLabel = PaymentMethods::documentTypeLabel($config['document_type'] ?? '');
                    @endphp

                    <div class="mt-5 rounded-2xl border border-espresso/10 bg-cream/40 p-5">
                        <p class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-cacao">
                            Datos para realizar el pago
                        </p>

                        <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                            @if ($selectedMethod->type === PaymentMethod::TYPE_PAGO_MOVIL)
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Banco:</dt>
                                    <dd class="text-chocolate/85">{{ $this->bankName($config['bank_code'] ?? null) }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Teléfono:</dt>
                                    <dd class="font-mono text-chocolate/85">{{ ($config['phone_prefix'] ?? '').'-'.($config['phone_number'] ?? '') }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Documento:</dt>
                                    <dd class="text-chocolate/85">{{ $documentLabel }} {{ $config['document_number'] ?? '' }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Titular:</dt>
                                    <dd class="text-chocolate/85">{{ $config['holder_name'] ?? '—' }}</dd>
                                </div>
                            @elseif ($selectedMethod->type === PaymentMethod::TYPE_TRANSFER)
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Banco:</dt>
                                    <dd class="text-chocolate/85">{{ $this->bankName($config['bank_code'] ?? null) }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Cuenta:</dt>
                                    <dd class="font-mono text-chocolate/85">{{ $config['account_number'] ?? '—' }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Documento:</dt>
                                    <dd class="text-chocolate/85">{{ $documentLabel }} {{ $config['document_number'] ?? '' }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Titular:</dt>
                                    <dd class="text-chocolate/85">{{ $config['holder_name'] ?? '—' }}</dd>
                                </div>
                            @elseif ($selectedMethod->type === PaymentMethod::TYPE_PAYPAL)
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Correo de PayPal:</dt>
                                    <dd class="text-chocolate/85">{{ $config['email'] ?? '—' }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Modo:</dt>
                                    <dd class="text-chocolate/85">{{ ($config['mode'] ?? 'sandbox') === 'live' ? 'Producción' : 'Pruebas (sandbox)' }}</dd>
                                </div>
                            @elseif ($selectedMethod->type === PaymentMethod::TYPE_BINANCE)
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Pay ID / correo:</dt>
                                    <dd class="text-chocolate/85">{{ $config['pay_id'] ?? '—' }}</dd>
                                </div>
                                <div class="flex flex-wrap gap-1">
                                    <dt class="font-semibold text-cacao">Destinatario:</dt>
                                    <dd class="text-chocolate/85">{{ $config['recipient_name'] ?? '—' }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if ($selectedMethod->instructions)
                            <p class="mt-4 border-t border-espresso/10 pt-4 text-xs leading-relaxed text-chocolate/75">
                                {{ $selectedMethod->instructions }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <x-label for="checkout-payment-reference" value="Referencia del pago" />
                            <x-input
                                id="checkout-payment-reference"
                                type="text"
                                wire:model="paymentReference"
                                class="mt-1 block w-full"
                                maxlength="255"
                                placeholder="Número de operación o referencia"
                                required
                            />
                            <p class="mt-2 text-xs text-chocolate/70">
                                Coloca la referencia o número de comprobante de tu pago.
                            </p>
                            <x-input-error for="paymentReference" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="checkout-payment-proof" value="Comprobante (opcional)" />
                            <input
                                id="checkout-payment-proof"
                                type="file"
                                wire:model="paymentProof"
                                accept="image/png,image/jpeg,image/webp,application/pdf"
                                class="mt-1 block w-full text-sm text-chocolate/80 file:mr-4 file:rounded-full file:border-0 file:bg-espresso file:px-4 file:py-2 file:text-xs file:font-semibold file:uppercase file:tracking-widest file:text-cream hover:file:bg-chocolate"
                            >
                            <p class="mt-2 text-xs text-chocolate/70">JPG, PNG, WEBP o PDF. Máximo 4 MB.</p>

                            <p wire:loading wire:target="paymentProof" class="mt-1 text-xs font-semibold text-cacao">
                                Subiendo comprobante...
                            </p>

                            @error('paymentProof')
                                <p class="mt-2 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                @endif
            @endif
        </section>
    </div>

    <aside class="lg:sticky lg:top-28">
        <div class="rounded-3xl border border-espresso/10 bg-ivory p-6 shadow-card sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-espresso">Tu pedido</h2>
            <span class="mt-3 block h-px w-12 rounded-full bg-gold" aria-hidden="true"></span>

            <ul class="mt-6 space-y-4">
                @foreach ($this->cartItems as $item)
                    <li wire:key="summary-item-{{ $item['id'] }}" class="flex items-start justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-espresso">{{ $item['product']->name }}</p>
                            <p class="text-xs text-chocolate/65">
                                {{ $item['quantity'] }} × {{ $item['product']->formattedPrice() }}
                            </p>
                        </div>
                        <span class="shrink-0 font-semibold text-espresso">{{ Currency::usd($item['subtotal']) }}</span>
                    </li>
                @endforeach
            </ul>

            <dl class="mt-6 space-y-2 border-t border-espresso/10 pt-5 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-chocolate/75">Subtotal</dt>
                    <dd class="font-semibold text-espresso">{{ Currency::usd($this->subtotalUsd) }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-chocolate/75">Entrega</dt>
                    <dd class="text-xs font-semibold text-cacao">
                        {{ Order::DELIVERY_TYPES[$deliveryType] ?? 'Por definir' }}
                    </dd>
                </div>
            </dl>

            <div class="mt-5 border-t border-espresso/10 pt-5">
                <div class="flex items-end justify-between gap-4">
                    <span class="text-sm font-bold uppercase tracking-[0.16em] text-cacao">Total</span>
                    <div class="text-right">
                        <p class="font-display text-3xl font-semibold text-espresso">{{ Currency::usd($this->subtotalUsd) }}</p>
                        @if ($this->totalBs !== null)
                            <p class="mt-1 text-sm font-semibold text-chocolate/70">{{ Currency::bolivars($this->totalBs) }}</p>
                        @endif
                    </div>
                </div>

                @if ($this->bcvRate)
                    <p class="mt-3 text-xs leading-relaxed text-chocolate/60">
                        Tasa BCV referencial:
                        <span class="font-semibold text-cacao">{{ Currency::bolivars($this->bcvRate) }} por USD</span>.
                        Se guardará al confirmar el pedido.
                    </p>
                @endif
            </div>

            @error('cart')
                <p class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                    {{ $message }}
                </p>
            @enderror

            <button
                type="submit"
                class="btn-brand mt-6 w-full disabled:cursor-not-allowed disabled:opacity-60"
                wire:loading.attr="disabled"
                wire:target="placeOrder,paymentProof"
                @disabled($this->paymentMethods->isEmpty())
            >
                <span wire:loading.remove wire:target="placeOrder">Confirmar pedido</span>
                <span wire:loading wire:target="placeOrder">Procesando...</span>
            </button>

            <p class="mt-3 text-center text-xs leading-relaxed text-chocolate/65">
                Al confirmar reservamos el stock de los insumos y registramos tu pago como
                <span class="font-semibold text-cacao">en revisión</span>.
            </p>

            <a href="{{ route('cart.index') }}" class="mt-4 block text-center text-xs font-bold uppercase tracking-[0.18em] text-cacao underline decoration-caramel decoration-2 underline-offset-4 transition hover:text-caramel">
                Volver al carrito
            </a>
        </div>
    </aside>
</form>
