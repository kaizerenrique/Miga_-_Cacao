@php
    $orderUrl = route('orders.confirmation', ['order' => $order]);
    $buttonStyle = 'display:inline-block;padding:14px 26px;border-radius:999px;background-color:#291A16;color:#F1E5D2;font-size:12px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;text-decoration:none;';
@endphp

<x-emails.layout
    :title="$approved ? 'Tu pago fue confirmado' : 'Necesitamos revisar tu pago'"
    :preheader="$approved ? 'Confirmamos el pago de tu pedido '.$order->number.'.' : 'Tu pago del pedido '.$order->number.' fue rechazado.'"
>
    <p style="margin:0 0 12px;">Hola {{ $order->customer_name }},</p>

    @if ($approved)
        <p style="margin:0 0 12px;">
            Confirmamos el pago de tu pedido
            <strong style="color:#291A16;">{{ $order->number }}</strong>.
            El pedido pasó a estado <strong style="color:#291A16;">Pagado</strong> y comenzaremos su preparación.
        </p>
    @else
        <p style="margin:0 0 12px;">
            El pago registrado para tu pedido
            <strong style="color:#291A16;">{{ $order->number }}</strong>
            no pudo ser verificado y fue rechazado.
        </p>

        @if ($payment->review_notes)
            <div style="margin:18px 0;padding:14px 16px;border-radius:14px;background-color:#FEF2F2;font-size:13px;line-height:1.6;color:#B91C1C;">
                <strong>Motivo:</strong> {{ $payment->review_notes }}
            </div>
        @endif

        <p style="margin:0 0 12px;">
            Verifica los datos de pago y envíanos una nueva referencia o comprobante para validarlo.
            También puedes escribirnos por WhatsApp para coordinar la corrección.
        </p>
    @endif

    <x-emails.order-summary :order="$order" />

    <x-emails.payment-summary :payment="$payment" :order="$order" />

    <p style="margin:24px 0 8px;text-align:center;">
        <a href="{{ $orderUrl }}" style="{{ $buttonStyle }}">Ver mi pedido</a>
    </p>

    @if ($payment->verified_at)
        <p style="margin:16px 0 0;font-size:13px;color:#79523C;">
            Revisado el {{ $payment->verified_at->format('d/m/Y H:i') }}.
        </p>
    @endif
</x-emails.layout>
