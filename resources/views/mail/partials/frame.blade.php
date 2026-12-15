<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>{{ $title }}</title></head>
<body style="margin:0;padding:24px;background:#f5f8f8;font-family:Arial,Helvetica,sans-serif;color:#3d5560;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:14px;border:1px solid #e3ecee;">
        <tr><td style="padding:22px 28px;border-bottom:1px solid #e3ecee;font-weight:bold;color:#1f7a8c;font-size:16px;">{{ config('clinic.name') }}</td></tr>
        <tr><td style="padding:28px;">
            <h1 style="margin:0 0 16px;font-size:20px;color:#0f2a33;">{{ $title }}</h1>
            {{ $slot }}
        </td></tr>
        <tr><td style="padding:18px 28px;border-top:1px solid #e3ecee;font-size:12px;color:#6b8089;">
            {{ config('clinic.address') }} · {{ config('clinic.phone') }} · {{ config('clinic.email') }}
        </td></tr>
    </table>
</body>
</html>
