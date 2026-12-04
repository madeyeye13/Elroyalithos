<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Please confirm your subscription</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;color:#333;">
    <div style="max-width:560px;margin:0 auto;background:#ffffff;">
        <div style="background:#a22a72;background:linear-gradient(135deg,#a22a72,#e31f21);color:#ffffff;padding:28px 24px;text-align:center;">
            <h1 style="margin:0;font-size:22px;">El Royalithos Catering Institute</h1>
        </div>
        <div style="padding:28px 24px;line-height:1.6;">
            <h2 style="color:#a22a72;margin-top:0;">Please confirm your subscription</h2>
            <p>Hello{{ $subscriber->name ? ' ' . $subscriber->name : '' }},</p>
            <p>Someone (hopefully you) asked to receive the El Royalithos newsletter at this email address. Please click the button below to confirm.</p>
            <p style="text-align:center;margin:30px 0;">
                <a href="{{ $subscriber->confirm_url }}" style="background:#a22a72;color:#ffffff;padding:13px 28px;text-decoration:none;font-weight:bold;border-radius:4px;display:inline-block;">Yes, subscribe me</a>
            </p>
            <p style="font-size:14px;color:#555;">If you didn't request this, simply ignore this email. You won't be subscribed and won't hear from us again.</p>
        </div>
        <div style="background:#f8f8f8;padding:18px 24px;text-align:center;font-size:12px;color:#888;">
            &copy; {{ date('Y') }} El Royalithos Catering Institute Ltd, Lagos.
        </div>
    </div>
</body>
</html>
