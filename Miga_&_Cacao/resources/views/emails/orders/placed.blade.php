@php
    $orderUrl = route('orders.confirmation', ['order' => $order]);
    $buttonStyle = 'display:inline-block;padding:14px 26px;border-radius:999px;background-color:#291A16;color:#F1E5D2;font-size:12px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;text-decoration:none;';
@endphp

<x-emails.layout :title="'¡Gracias por tu pedido!'" :preheader="'Registramos tu pedido '.$order->number.' y tu pago quedó en revisión.'">
    <p style="margin:0 0 12px;">Hola {{ $order->customer_name }},</p>

    <p style="margin:0 0 12px;">
        Recibimos tu pedido <strong style="color:#291A16;">{{ $order->number }}</strong>.
        Tu pedido quedó en estado
        <strong style="color:#291A16;">{{ $order->statusLabel() }}</strong>
        y te contactaremos para confirmar los detalles.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;">
        <tr>
            <td style="padding:12px 16px;border-radius:14px;background-color:#F1E5D2;font-size:13px;line-height:1.6;color:#493025;">
                <p style="margin:0;">
                    <strong style="color:#79523C;">Entrega:</strong> {{ $order->deliveryTypeLabel() }}
                </p>
                @if ($order->delivery_type === \App\Models\Order::DELIVERY_COORDINATED && $order->delivery_address)
                    <p style="margin:4px 0 0;">
                        <strong style="color:#79523C;">Dirección:</strong> {{ $order->delivery_address }}
                    </p>
                    @if ($order->delivery_reference)
                        <p style="margin:4px 0 0;">
                            <strong style="color:#79523C;">Referencia:</strong> {{ $order->delivery_reference }}
                        </p>
                    @endif
                @endif
                <p style="margin:4px 0 0;">
                    <strong style="color:#79523C;">Teléfono:</strong>
                    {{ $order->customer_phone_prefix }}-{{ $order->customer_phone_number }}
                </p>
            </td>
        </tr>
    </table>

    <x-emails.order-summary :order="$order" />

    @if ($payment)
        <x-emails.payment-summary :payment="$payment" :order="$order" />
    @endif

    <p style="margin:24px 0 8px;text-align:center;">
        <a href="{{ $orderUrl }}" style="{{ $buttonStyle }}">Ver mi pedido</a>
    </p>

    <p style="margin:16px 0 0;font-size:13px;color:#79523C;">
        Este correo fue enviado a {{ $order->customer_email }} porque registraste un pedido en Miga &amp; Cacao.
        Si no reconoces esta compra, respóndenos a este mensaje.
    </p>
</x-emails.layout>
