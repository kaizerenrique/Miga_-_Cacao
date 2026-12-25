@props(['order'])

@php
    $textMuted = 'color:#79523C;font-size:13px;';
    $cellBase = 'padding:10px 12px;border-bottom:1px solid rgba(41,26,22,0.08);font-size:13px;color:#493025;';
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:22px 0;border:1px solid rgba(41,26,22,0.08);border-radius:16px;overflow:hidden;background-color:#F1E5D2;">
    <tr>
        <td style="background-color:#F1E5D2;padding:12px 16px;font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;color:#79523C;">
            Detalle del pedido
        </td>
    </tr>

    <tr>
        <td style="padding:4px 8px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @foreach ($order->items as $item)
                    <tr>
                        <td style="{{ $cellBase }}">
                            <strong style="color:#291A16;">{{ $item->name }}</strong>
                            @if ($item->unit)
                                <span style="display:block;{{ $textMuted }}">{{ $item->unit }}</span>
                            @endif
                        </td>
                        <td align="center" style="{{ $cellBase }}white-space:nowrap;">
                            {{ $item->quantity }} × {{ $item->formattedPriceUsd() }}
                        </td>
                        <td align="right" style="{{ $cellBase }}white-space:nowrap;font-weight:700;color:#291A16;">
                            {{ $item->formattedSubtotalUsd() }}
                        </td>
                    </tr>
                @endforeach
            </table>
        </td>
    </tr>

    <tr>
        <td style="padding:14px 16px;background-color:#FBF7F1;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td align="right" style="font-size:13px;color:#493025;padding-bottom:4px;">
                        Total
                    </td>
                    <td align="right" width="140" style="font-size:18px;font-weight:700;color:#291A16;padding-bottom:4px;">
                        {{ $order->formattedTotalUsd() }}
                    </td>
                </tr>
                @if ($bsTotal = $order->formattedTotalBs())
                    <tr>
                        <td align="right" style="font-size:12px;color:#79523C;">
                            Equivalente
                        </td>
                        <td align="right" style="font-size:13px;font-weight:600;color:#79523C;">
                            {{ $bsTotal }}
                        </td>
                    </tr>
                @endif
                @if ($rate = $order->formattedExchangeRate())
                    <tr>
                        <td colspan="2" align="right" style="padding-top:6px;font-size:11px;color:#79523C;">
                            Tasa BCV guardada: {{ $rate }} por USD
                        </td>
                    </tr>
                @endif
            </table>
        </td>
    </tr>
</table>
