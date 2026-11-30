<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email Address — {{ config('app.name') }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f5; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#18181b;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#f4f4f5; padding:40px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:480px; margin-bottom:20px;">
                    <tr>
                        <td align="center" style="padding:4px 0;">
                            @if(isset($message))
                                <img src="{{ $message->embed(public_path('images/logo.png')) }}"
                                     alt="{{ config('app.name') }}"
                                     style="height:32px; width:auto; max-width:260px; display:block; border:0; margin:0 auto;">
                            @endif
                        </td>
                    </tr>
                </table>

                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:480px; background-color:#ffffff; border:1px solid #e4e4e7; border-radius:6px;">
                    <tr>
                        <td style="padding:32px 32px 28px 32px;">
                            <h1 style="margin:0 0 14px 0; font-size:20px; line-height:1.35; font-weight:600; color:#18181b; text-align:center;">
                                Verify your email address
                            </h1>

                            <p style="margin:0 0 14px 0; font-size:14px; line-height:1.65; color:#3f3f46;">
                                Hi {{ $name ?? ($user->name ?? 'there') }},
                            </p>

                            @php
                                $verificationCode = $code ?? null;
                                $verificationUrl = $url ?? null;
                            @endphp

                            @if(!empty($verificationCode))
                                <p style="margin:0 0 24px 0; font-size:14px; line-height:1.65; color:#3f3f46;">
                                    Enter the 6-digit verification code below to finish creating your account. This code expires in {{ $minutes ?? ($count ?? 15) }} minutes.
                                </p>

                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-bottom:24px;">
                                    <tr>
                                        <td align="center" style="padding:14px 20px; background-color:#f4f4f5; border:1px solid #e4e4e7; border-radius:4px;">
                                            <span style="font-size:26px; font-weight:700; letter-spacing:8px; color:#18181b; display:inline-block;">
                                                {{ $verificationCode }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            @elseif(!empty($verificationUrl))
                                <p style="margin:0 0 24px 0; font-size:14px; line-height:1.65; color:#3f3f46;">
                                    Thank you for signing up. Click the button below to verify your email address. This link expires in {{ $count ?? ($minutes ?? 60) }} minutes.
                                </p>

                                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-bottom:24px;">
                                    <tr>
                                        <td align="center">
                                            <a href="{{ $verificationUrl }}"
                                               style="display:inline-block; padding:11px 24px; background-color:#18181b; color:#ffffff; text-decoration:none; font-size:14px; font-weight:600; border-radius:4px;">
                                                Verify Email Address
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <hr style="border:none; border-top:1px solid #e4e4e7; margin:0 0 18px 0;">

                            <p style="margin:0; font-size:12px; line-height:1.6; color:#71717a;">
                                If you didn't request this, you can safely ignore this email.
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