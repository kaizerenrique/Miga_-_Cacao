@props(['title', 'preheader' => null])

@php
    $brandLogo = asset('images/brand/'.rawurlencode('logotipo oficial para Miga & Cacao.png'));
    $year = date('Y');
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background-color:#F1E5D2;font-family:Lato,Arial,Helvetica,sans-serif;color:#291A16;-webkit-text-size-adjust:100%;">
    @if ($preheader)
        <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
            {{ $preheader }}
        </div>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F1E5D2;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:620px;background-color:#FBF7F1;border-radius:24px;overflow:hidden;border:1px solid rgba(41,26,22,0.08);">
                    <tr>
                        <td align="center" style="background-color:#291A16;padding:22px 28px;">
                            <img
                                src="{{ $brandLogo }}"
                                alt="Miga & Cacao"
                                width="150"
                                style="display:block;height:auto;width:150px;max-width:100%;"
                            >
                            <p style="margin:10px 0 0;font-family:Georgia,'Times New Roman',serif;font-style:italic;font-size:14px;color:#F1E5D2;opacity:0.8;">
                                Ingredientes para crear, sabores para disfrutar.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px 28px 28px;font-size:15px;line-height:1.65;color:#493025;">
                            <h1 style="margin:0 0 16px;font-family:Georgia,'Times New Roman',serif;font-size:26px;line-height:1.25;font-weight:600;color:#291A16;">
                                {{ $title }}
                            </h1>

                            <div style="height:2px;width:56px;background-color:#BD8245;border-radius:999px;margin:0 0 22px;"></div>

                            {{ $slot }}
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="background-color:#F1E5D2;padding:20px 28px;font-size:12px;line-height:1.6;color:#493025;">
                            <p style="margin:0;font-weight:600;color:#79523C;">Miga &amp; Cacao</p>
                            <p style="margin:4px 0 0;opacity:0.8;">
                                Insumos de repostería y postres artesanales por encargo.
                            </p>
                            <p style="margin:10px 0 0;opacity:0.65;">
                                © {{ $year }} Miga &amp; Cacao. Todos los derechos reservados.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
