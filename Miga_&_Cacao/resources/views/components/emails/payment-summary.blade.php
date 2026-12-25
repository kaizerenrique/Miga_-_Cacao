@use('App\Models\PaymentMethod')
@use('App\Support\Currency')
@use('App\Support\PaymentMethods')

@props(['payment', 'order'])

@php
    $documentLabel = PaymentMethods::documentTypeLabel((string) $payment->detail('document_type', ''));
    $bankCode = $payment->detail('bank_code');
    $bankName = blank($bankCode)
        ? 'Sin banco'
        : (app(\Kaizerenrique\Venezuelageo\Venezuelageo::class)->banco($bankCode)?->nombre ?? $bankCode);

    $labelStyle = 'color:#79523C;font-weight:700;';
    $rowStyle = 'padding:6px 0;font-size:13px;line-height:1.5;color:#493025;';
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;border:1px solid rgba(41,26,22,0.08);border-radius:16px;background-color:#F1E5D2;padding:14px 16px;">
    <tr>
        <td style="padding:12px 16px 6px;font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;color:#79523C;">
            Pago registrado
        </td>
    </tr>
    <tr>
        <td style="padding:0 16px 12px;">
            <p style="margin:0 0 8px;font-size:14px;font-weight:700;color:#291A16;">
                {{ $payment->label ?: $payment->typeLabel() }}
                <span style="display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;background:#FBF7F1;font-size:11px;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;color:#79523C;">
                    {{ $payment->statusLabel() }}
                </span>
            </p>

            <p style="{{ $rowStyle }}margin:0;">
                <span style="{{ $labelStyle }}">Referencia:</span>
                <span style="font-family:monospace;">{{ $payment->reference ?: '—' }}</span>
            </p>
            <p style="{{ $rowStyle }}margin:0;">
                <span style="{{ $labelStyle }}">Monto:</span>
                {{ Currency::usd((float) $payment->amount_usd) }}
                @if ($payment->amount_bs !== null)
                    <span style="color:#79523C;">({{ Currency::bolivars((float) $payment->amount_bs) }})</span>
                @endif
            </p>

            @if ($payment->type === PaymentMethod::TYPE_PAGO_MOVIL)
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Banco:</span> {{ $bankName }}
                </p>
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Teléfono:</span>
                    <span style="font-family:monospace;">{{ $payment->detail('phone_prefix') }}-{{ $payment->detail('phone_number') }}</span>
                </p>
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Documento:</span>
                    {{ $documentLabel }} {{ $payment->detail('document_number') }}
                </p>
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Titular:</span> {{ $payment->detail('holder_name') }}
                </p>
            @elseif ($payment->type === PaymentMethod::TYPE_TRANSFER)
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Banco:</span> {{ $bankName }}
                </p>
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Cuenta:</span>
                    <span style="font-family:monospace;">{{ $payment->detail('account_number') }}</span>
                </p>
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Documento:</span>
                    {{ $documentLabel }} {{ $payment->detail('document_number') }}
                </p>
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Titular:</span> {{ $payment->detail('holder_name') }}
                </p>
            @elseif ($payment->type === PaymentMethod::TYPE_PAYPAL)
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Correo de PayPal:</span> {{ $payment->detail('email') }}
                </p>
            @elseif ($payment->type === PaymentMethod::TYPE_BINANCE)
                <p style="{{ $rowStyle }}margin:0;">
                    <span style="{{ $labelStyle }}">Pay ID / correo:</span> {{ $payment->detail('pay_id') }}
                </p>
                @if ($payment->detail('recipient_name'))
                    <p style="{{ $rowStyle }}margin:0;">
                        <span style="{{ $labelStyle }}">Destinatario:</span> {{ $payment->detail('recipient_name') }}
                    </p>
                @endif
            @endif

            @if ($payment->review_notes && $payment->status === \App\Models\OrderPayment::STATUS_REJECTED)
                <p style="{{ $rowStyle }}margin:8px 0 0;">
                    <span style="{{ $labelStyle }}">Motivo:</span> {{ $payment->review_notes }}
                </p>
            @endif
        </td>
    </tr>
</table>
