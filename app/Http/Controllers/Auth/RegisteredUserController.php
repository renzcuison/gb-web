<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    private const EXPIRY_MINUTES = 15;

    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Stage registration data and send a verification code before creating the account.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $previousToken = $request->session()->get('pending_registration_token');
        if ($previousToken) {
            Cache::forget($this->cacheKey($previousToken));
        }

        $token = Str::uuid()->toString();
        $code = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(self::EXPIRY_MINUTES);

        Cache::put($this->cacheKey($token), [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'code' => $code,
        ], $expiresAt);

        $request->session()->put('pending_registration_token', $token);

        $status = $this->sendVerificationCode(
            $validated['email'],
            $validated['name'],
            $code,
            self::EXPIRY_MINUTES
        );

        return redirect()->route('register.verify.notice')
            ->with('status', $status);
    }

    /**
     * Show the pre-registration code verification screen.
     */
    public function showVerify(Request $request): Response|RedirectResponse
    {
        $token = $request->session()->get('pending_registration_token');
        $pending = $token ? Cache::get($this->cacheKey($token)) : null;

        if (! $pending) {
            return redirect()->route('register')
                ->withErrors([
                    'email' => 'Your verification session expired. Please register again.',
                ]);
        }

        return Inertia::render('Auth/VerifyRegistration', [
            'email' => $pending['email'],
            'expiresInMinutes' => self::EXPIRY_MINUTES,
            'status' => session('status'),
        ]);
    }

    /**
     * Verify the 6-digit code and create the user account.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function verify(Request $request): RedirectResponse
    {
        $cleanCode = preg_replace('/\D/', '', (string) $request->input('code', ''));
        $request->merge(['code' => $cleanCode]);

        $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ]);

        $token = $request->session()->get('pending_registration_token');
        $pending = $token ? Cache::get($this->cacheKey($token)) : null;

        if (! $pending) {
            throw ValidationException::withMessages([
                'code' => 'This verification code has expired. Please register again to request a new code.',
            ]);
        }

        if (! hash_equals((string) $pending['code'], $cleanCode)) {
            throw ValidationException::withMessages([
                'code' => 'The verification code you entered is invalid.',
            ]);
        }

        if (User::where('email', $pending['email'])->exists()) {
            Cache::forget($this->cacheKey($token));
            $request->session()->forget('pending_registration_token');

            return redirect()->route('login')
                ->with('status', 'An account with this email already exists. Please log in.');
        }

        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'password' => $pending['password'],
            'email_verified_at' => now(),
        ]);

        Cache::forget($this->cacheKey($token));
        $request->session()->forget('pending_registration_token');

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            Log::warning('Post-registration event listener failed', [
                'user_id' => $user->id,
                'email' => $user->email,
                'message' => $e->getMessage(),
            ]);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        if (! $user->isAdmin()) {
            $request->session()->forget('url.intended');

            return redirect(route('storefront.index', absolute: false));
        }

        return redirect()->intended($user->homeRoute());
    }

    /**
     * Resend a fresh 6-digit verification code for the staged registration.
     */
    public function resend(Request $request): RedirectResponse
    {
        $token = $request->session()->get('pending_registration_token');
        $pending = $token ? Cache::get($this->cacheKey($token)) : null;

        if (! $pending) {
            return redirect()->route('register')
                ->withErrors([
                    'email' => 'Your verification session expired. Please register again.',
                ]);
        }

        $code = (string) random_int(100000, 999999);
        $pending['code'] = $code;

        Cache::put($this->cacheKey($token), $pending, now()->addMinutes(self::EXPIRY_MINUTES));

        $status = $this->sendVerificationCode(
            $pending['email'],
            $pending['name'],
            $code,
            self::EXPIRY_MINUTES
        );

        return back()->with('status', $status);
    }

    private function cacheKey(string $token): string
    {
        return "pending_registration:{$token}";
    }

    private function sendVerificationCode(string $email, string $name, string $code, int $minutes): string
    {
        try {
            Mail::send('emails.verify-email', [
                'name' => $name,
                'code' => $code,
                'minutes' => $minutes,
            ], function ($message) use ($email) {
                $message->to($email)
                    ->subject('Verify Your Email Address — '.config('app.name'));
            });

            return "We sent a 6-digit verification code to {$email}. Enter it below to complete your registration.";
        } catch (\Throwable $e) {
            Log::warning('Pre-registration verification email could not be sent immediately', [
                'email' => $email,
                'message' => $e->getMessage(),
            ]);

            return 'Registration staged, but we could not send the email right now. Please try resending the code shortly.';
        }
    }
}