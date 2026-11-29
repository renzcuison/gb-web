<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Vite::prefetch(concurrency: 3);

        ResetPassword::toMailUsing(function ($notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $broker = config('auth.defaults.passwords', 'users');
            $expire = config("auth.passwords.{$broker}.expire", 60);

            return (new MailMessage)
                ->subject('Reset Your Password')
                ->view('emails.reset-password', [
                    'url' => $url,
                    'count' => $expire,
                    'user' => $notifiable,
                ]);
        });

        VerifyEmail::toMailUsing(function ($notifiable, string $verificationUrl) {
            $expire = Config::get('auth.verification.expire', 60);

            return (new MailMessage)
                ->subject('Verify Your Email Address')
                ->view('emails.verify-email', [
                    'url' => $verificationUrl,
                    'count' => $expire,
                    'user' => $notifiable,
                ]);
        });
    }
}