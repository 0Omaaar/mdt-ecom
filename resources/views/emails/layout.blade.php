<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
</head>
<body style="margin:0;padding:0;background:#F5F8FC;color:#142641;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#F5F8FC;">
        <tr>
            <td align="center" style="padding:18px 10px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#fff;border:1px solid #D8E3EF;">
                    <tr>
                        <td style="padding:12px 22px;background:#fff;border-top:4px solid #0063D1;border-bottom:1px solid #D8E3EF;">
                            @php
                                $logoPath = public_path('images/images/Login/newlogo.png');
                                $logoSrc = (isset($message) && is_file($logoPath)) ? $message->embed($logoPath) : asset('images/images/Login/newlogo.png');
                            @endphp
                            <a href="{{ route('home') }}"><img src="{{ $logoSrc }}" alt="Mobidigitech" width="176" style="display:block;width:176px;height:auto;border:0;"></a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:22px;font-size:15px;line-height:1.55;overflow-wrap:anywhere;">
                            @yield('content')
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
