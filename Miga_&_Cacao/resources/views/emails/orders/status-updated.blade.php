@php
    $orderUrl = route('orders.confirmation', ['order' => $order]);
    $buttonStyle = 'display:inline-block;padding:14px 26px;border-radius:999px;background-color:#291A16;color:#F1E5D2;font-size:12px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;text-decoration:none;';
@endphp

<x-emails.layout :title="'Tu pedido está '.strtolower($statusLabel)" :preheader="'Actualizamos el estado de tu pedido '.$order->number.'.'">
    <p style="margin:0 0 12px;">Hola {{ $order->customer_name }},</p>

    <p style="margin:0 0 12px;">
        Te informamos que el estado de tu pedido
        <strong style="color:#291A16;">{{ $order->number }}</strong> cambió a
        <strong style="color:#291A16;">{{ $statusLabel }}</strong>.
    </p>

    @if ($previousStatusLabel)
        <p style="margin:0 0 12px;font-size:13px;color:#79523C;">
            Estado anterior: {{ $previousStatusLabel }}.
        </p>
    @endif

    @if ($order->status === \App\Models\Order::STATUS_CANCELLED)
        <div style="margin:18px 0;padding:14px 16px;border-radius:14px;background-color:#FEF2F2;font-size:13px;line-height:1.6;color:#B91C1C;">
            El pedido fue cancelado. Si tienes dudas sobre esta decisión, contáctanos por WhatsApp para revisarlo.
        </div>
    @elseif ($order->status === \App\Models\Order::STATUS_PAYMENT_REJECTED)
        <div style="margin:18px 0;padding:14px 16px;border-radius:14px;background-color:#FEF2F2;font-size:13px;line-height:1.6;color:#B91C1C;">
            El pago registrado fue rechazado. Puedes revisar los datos de pago y enviarnos una nueva referencia para validarlo.
        </div>
    @elseif ($order->status === \App\Models\Order::STATUS_READY)
        <div style="margin:18px 0;padding:14px 16px;border-radius:14px;background-color:#F1E5D2;font-size:13px;line-height:1.6;color:#493025;">
            Tu pedido está listo. Coordinaremos contigo la entrega o retiro en tienda.
        </div>
    @elseif ($order->status === \App\Models\Order::STATUS_DELIVERED)
        <div style="margin:18px 0;padding:14px 16px;border-radius:14px;background-color:#F1E5D2;font-size:13px;line-height:1.6;color:#493025;">
            ¡Gracias por tu compra! Esperamos que disfrutes mucho tu pedido.
        </div>
    @endif

    <x-emails.order-summary :order="$order" />

    <p style="margin:24px 0 8px;text-align:center;">
        <a href="{{ $orderUrl }}" style="{{ $buttonStyle }}">Ver mi pedido</a>
    </p>

    @if ($order->created_at)
        <p style="margin:16px 0 0;font-size:13px;color:#79523C;">
            Pedido realizado el {{ $order->created_at->format('d/m/Y H:i') }}.
        </p>
    @endif
</x-emails.layout>
