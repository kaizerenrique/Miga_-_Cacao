@use('App\Models\PaymentMethod')
@use('App\Support\Currency')
@use('App\Support\PaymentMethods')

@props(['payment'])

@php
    $documentLabel = PaymentMethods::documentTypeLabel((string) $payment->detail('document_type', ''));
    $bankName = fn (?string $code): string => blank($code)
        ? 'Sin banco'
        : (app(\Kaizerenrique\Venezuelageo\Venezuelageo::class)->banco($code)?->nombre ?? $code);
@endphp

<div {{ $attributes }}>
    <dl class="grid gap-3 text-sm text-chocolate/80 sm:grid-cols-2">
        <div class="flex flex-wrap gap-1">
            <dt class="font-semibold text-cacao">Referencia:</dt>
            <dd class="font-mono">{{ $payment->reference ?: '—' }}</dd>
        </div>
        <div class="flex flex-wrap gap-1">
            <dt class="font-semibold text-cacao">Monto:</dt>
            <dd>
                {{ Currency::usd((float) $payment->amount_usd) }}
                @if ($payment->amount_bs !== null)
                    <span class="block text-xs text-chocolate/65">{{ Currency::bolivars((float) $payment->amount_bs) }}</span>
                @endif
            </dd>
        </div>

        @if ($payment->type === PaymentMethod::TYPE_PAGO_MOVIL)
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Banco:</dt>
                <dd>{{ $bankName($payment->detail('bank_code')) }}</dd>
            </div>
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Teléfono:</dt>
                <dd class="font-mono">{{ $payment->detail('phone_prefix') }}-{{ $payment->detail('phone_number') }}</dd>
            </div>
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Documento:</dt>
                <dd>{{ $documentLabel }} {{ $payment->detail('document_number') }}</dd>
            </div>
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Titular:</dt>
                <dd>{{ $payment->detail('holder_name') }}</dd>
            </div>
        @elseif ($payment->type === PaymentMethod::TYPE_TRANSFER)
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Banco:</dt>
                <dd>{{ $bankName($payment->detail('bank_code')) }}</dd>
            </div>
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Cuenta:</dt>
                <dd class="font-mono">{{ $payment->detail('account_number') }}</dd>
            </div>
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Documento:</dt>
                <dd>{{ $documentLabel }} {{ $payment->detail('document_number') }}</dd>
            </div>
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Titular:</dt>
                <dd>{{ $payment->detail('holder_name') }}</dd>
            </div>
        @elseif ($payment->type === PaymentMethod::TYPE_PAYPAL)
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Correo de PayPal:</dt>
                <dd>{{ $payment->detail('email') }}</dd>
            </div>
        @elseif ($payment->type === PaymentMethod::TYPE_BINANCE)
            <div class="flex flex-wrap gap-1">
                <dt class="font-semibold text-cacao">Pay ID / correo:</dt>
                <dd>{{ $payment->detail('pay_id') }}</dd>
            </div>
            @if ($payment->detail('recipient_name'))
                <div class="flex flex-wrap gap-1">
                    <dt class="font-semibold text-cacao">Destinatario:</dt>
                    <dd>{{ $payment->detail('recipient_name') }}</dd>
                </div>
            @endif
        @endif
    </dl>

    @if ($payment->detail('instructions'))
        <p class="mt-4 border-t border-espresso/10 pt-4 text-xs leading-relaxed text-chocolate/75">
            {{ $payment->detail('instructions') }}
        </p>
    @endif
</div>
