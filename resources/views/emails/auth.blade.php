<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f1ea;font-family:Arial,Helvetica,sans-serif;color:#1c1917;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f4f1ea;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="560" cellspacing="0" cellpadding="0" style="max-width:560px;width:100%;background:#ffffff;border:1px solid #e7e0d4;border-radius:8px;padding:28px;">
                    <tr>
                        <td>
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.5;">{{ $greeting }}</p>
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.6;">{{ $intro }}</p>
                            @if($actionUrl && $actionText)
                                <p style="margin:0 0 20px;">
                                    <a href="{{ $actionUrl }}" style="display:inline-block;background:#2e7d32;color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:6px;font-weight:700;">{{ $actionText }}</a>
                                </p>
                            @endif
                            @foreach($lines as $line)
                                <p style="margin:0 0 12px;font-size:14px;line-height:1.6;color:#44403c;">{{ $line }}</p>
                            @endforeach
                            <p style="margin:24px 0 0;font-size:13px;color:#78716c;">— {{ config('app.name') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
