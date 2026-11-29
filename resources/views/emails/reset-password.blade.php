<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password — {{ config('app.name') }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f5; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#18181b;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#f4f4f5; padding:40px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:480px; margin-bottom:20px;">
                    <tr>
                        <td align="center" style="padding:4px 0;">
                            <img src="{{ $message->embed(public_path('images/logo.png')) }}"
                                 alt="{{ config('app.name') }}"
                                 style="height:32px; width:auto; max-width:260px; display:block; border:0; margin:0 auto;">
                        </td>
                    </tr>
                </table>

                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:480px; background-color:#ffffff; border:1px solid #e4e4e7; border-radius:6px;">
                    <tr>
                        <td style="padding:32px 32px 28px 32px;">
                            <h1 style="margin:0 0 14px 0; font-size:20px; line-height:1.35; font-weight:600; color:#18181b; text-align:center;">
                                Reset your password
                            </h1>

                            <p style="margin:0 0 14px 0; font-size:14px; line-height:1.65; color:#3f3f46;">
                                Hi {{ $user->name ?? 'there' }},
                            </p>

                            <p style="margin:0 0 24px 0; font-size:14px; line-height:1.65; color:#3f3f46;">
                                We received a request to reset the password for your account. Click the button below to choose a new password. This link expires in {{ $count }} minutes.
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-bottom:24px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $url }}"
                                           style="display:inline-block; padding:11px 24px; background-color:#18181b; color:#ffffff; text-decoration:none; font-size:14px; font-weight:600; border-radius:4px;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <hr style="border:none; border-top:1px solid #e4e4e7; margin:0 0 18px 0;">

                            <p style="margin:0; font-size:12px; line-height:1.6; color:#71717a;">
                                If you didn't request a password reset, you can safely ignore this email. Your password will remain unchanged.
                            </p>
                        </td>
                    </tr>
                </table>

                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:480px; margin-top:18px;">
                    <tr>
                        <td align="center" style="font-size:12px; line-height:1.6; color:#71717a;">
                            Sent by {{ config('app.name') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>