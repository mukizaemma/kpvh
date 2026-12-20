<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:24px 12px;background:#eef5f8;font-family:Arial,Helvetica,sans-serif;color:#24323d;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="background:#0b2f4d;color:#ffffff;padding:20px 28px;font-size:17px;font-weight:bold;">Kivu Peace View Hotel</td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <h1 style="margin:0 0 10px;font-size:22px;line-height:1.3;color:#0b2f4d;">{{ $title }}</h1>
                            <p style="margin:0 0 20px;font-size:16px;line-height:1.5;">{{ $intro }}</p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;line-height:1.45;">
                                @foreach ($booking->summary() as $label => $value)
                                    <tr>
                                        <td valign="top" style="padding:9px 12px 9px 0;border-top:1px solid #e1e9ee;color:#5b6b77;width:130px;">{{ $label }}</td>
                                        <td valign="top" style="padding:9px 0;border-top:1px solid #e1e9ee;">{!! nl2br(e($value)) !!}</td>
                                    </tr>
                                @endforeach
                            </table>
                            @if ($button)
                                <p style="margin:26px 0 0;">
                                    <a href="{{ $button[1] }}" style="display:inline-block;background:#1f5f9c;color:#ffffff;text-decoration:none;padding:13px 22px;border-radius:8px;font-size:16px;">{{ $button[0] }}</a>
                                </p>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
