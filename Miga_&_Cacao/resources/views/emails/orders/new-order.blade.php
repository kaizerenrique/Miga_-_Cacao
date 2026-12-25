@php
    $orderUrl = route('admin.orders.show', ['order' => $order]);
    $buttonStyle = 'display:inline-block;padding:14px 26px;border-radius:999px;background-color:#291A16;color:#F1E5D2;font-size:12px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;text-decoration:none;';
@endphp

<x-emails.layout :title="'Nuevo pedido '.$order->number" :preheader="'Nuevo pedido de '.$order->customer_name.' por '.$order->formattedTotalUsd().'.'">
    <p style="margin:0 0 12px;">Equipo de Miga &amp; Cacao,</p>

    <p style="margin:0 0 12px;">
        Se registró un nuevo pedido
        <strong style="color:#291A16;">{{ $order->number }}</strong>
        de <strong style="color:#291A16;">{{ $order->customer_name }}</strong>
        por <strong style="color:#291A16;">{{ $order->formattedTotalUsd() }}</strong>.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:18px 0;">
        <tr>
            <td style="padding:12px 16px;border-radius:14px;background-color:#F1E5D2;font-size:13px;line-height:1.6;color:#493025;">
                <p style="margin:0;">
                    <strong style="color:#79523C;">Estado:</strong> {{ $order->statusLabel() }}
                </p>
                <p style="margin:4px 0 0;">
                    <strong style="color:#79523C;">Correo:</strong> {{ $order->customer_email }}
                </p>
                <p style="margin:4px 0 0;">
                    <strong style="color:#79523C;">Teléfono:</strong>
                    <span style="font-family:monospace;">{{ $order->customer_phone_prefix }}-{{ $order->customer_phone_number }}</span>
                </p>
                <p style="margin:4px 0 0;">
                    <strong style="color:#79523C;">Entrega:</strong> {{ $order->deliveryTypeLabel() }}
                </p>
                @if ($order->delivery_type === \App\Models\Order::DELIVERY_COORDINATED && $order->delivery_address)
                    <p style="margin:4px 0 0;">
                        <strong style="color:#79523C;">Dirección:</strong> {{ $order->delivery_address }}
                    </p>
                @endif
            </td>
        </tr>
    </table>

    <x-emails.order-summary :order="$order" />

    @if ($payment)
        <x-emails.payment-summary :payment="$payment" :order="$order" />
    @endif

    <p style="margin:24px 0 8px;text-align:center;">
        <a href="{{ $orderUrl }}" style="{{ $buttonStyle }}">Gestionar pedido</a>
    </p>

    <p style="margin:16px 0 0;font-size:13px;color:#79523C;">
        Recuerda verificar la referencia y el comprobante desde el panel administrativo.
    </p>
</x-emails.layout>
