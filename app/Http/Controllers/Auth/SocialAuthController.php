<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            $email = $socialUser->getEmail();
            $providerId = $socialUser->getId();

            if (! $providerId || ! $email) {
                throw new \RuntimeException('Provider did not return a valid account ID or email.');
            }

            $user = User::where('provider_id', $providerId)
                ->where('provider', $provider)
                ->first();

            if (! $user) {
                $existingUser = User::where('email', $email)->first();

                if ($existingUser) {
                    $existingUser->update([
                        'provider_id' => $providerId,
                        'provider' => $provider,
                        'email_verified_at' => $existingUser->email_verified_at ?? now(),
                    ]);
                    $user = $existingUser;
                } else {
                    $user = User::create([
                        'name' => $socialUser->getName() ?: strstr($email, '@', true) ?: 'User',
                        'email' => $email,
                        'provider' => $provider,
                        'provider_id' => $providerId,
                        'email_verified_at' => now(),
                        'password' => bcrypt(Str::random(24)),
                    ]);
                }
            }

            if (! $user->hasVerifiedEmail()) {
                $user->sendEmailVerificationNotification();

                return redirect()->route('login')
                    ->with('status', 'We sent a verification link to your email. Please verify your account before logging in.')
                    ->withErrors([
                        'email' => 'Your email address must be verified before you can log in.',
                    ]);
            }

            Auth::login($user);
            request()->session()->regenerate();

            if (! $user->isAdmin()) {
                session()->forget('url.intended');

                return redirect(route('storefront.index', absolute: false));
            }

            return redirect()->intended($user->homeRoute());
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback failed', [
                'provider' => $provider,
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            return redirect()->route('login')->withErrors([
                'email' => 'Google sign-in failed: ' . $e->getMessage(),
            ]);
        }
    }
}