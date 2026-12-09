<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
</head>
<body style="margin:0;padding:0;background:#f5f4ed;color:#181b16;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f5f4ed;">
        <tr>
            <td align="center" style="padding:18px 10px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#fff;border:1px solid #dce2d8;">
                    <tr>
                        <td style="padding:18px 22px;background:#1d281f;color:#fff;font-size:24px;font-weight:bold;letter-spacing:-1px;">
                            <a href="{{ route('home') }}" style="color:#fff;text-decoration:none;">mobidigitech<span style="color:#d9f24b;">.</span></a>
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
