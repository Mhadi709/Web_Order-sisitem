<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleSocialiteUser;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.index', ['activeTab' => 'masuk']);
    }

    public function login(Request $request, EmailVerificationService $verificationService): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        $user = Auth::user();
        $request->session()->regenerate();

        if ($user instanceof User && $user->email_verified_at === null) {
            Auth::logout();
            $request->session()->put([
                'email_verification_user_id' => $user->getKey(),
                'email_verification_purpose' => 'registration',
                'email_verification_source' => 'login',
                'email_verification_email' => $user->email,
            ]);
            $verificationService->issue($user, $user->email, 'registration');

            return redirect()->route('email.verification.show');
        }

        return redirect()->intended(route('products.index'));
    }

    public function redirectToGoogle(): RedirectResponse
    {
        if (! $this->googleLoginConfigured()) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google belum dikonfigurasi. Hubungi administrator aplikasi.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request, EmailVerificationService $verificationService): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google dibatalkan. Silakan coba lagi.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return redirect()->route('login')->withErrors([
                'google' => 'Sesi login Google kedaluwarsa. Silakan coba lagi.',
            ]);
        }

        if (! $googleUser instanceof GoogleSocialiteUser) {
            return redirect()->route('login')->withErrors([
                'google' => 'Data akun Google tidak dapat dibaca. Silakan coba lagi.',
            ]);
        }

        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $googleProfile = $googleUser->getRaw();
        $isEmailVerified = $googleProfile['email_verified']
            ?? $googleProfile['verified_email']
            ?? false;

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || $isEmailVerified !== true) {
            return redirect()->route('login')->withErrors([
                'google' => 'Google tidak memberikan alamat email yang valid dan terverifikasi.',
            ]);
        }

        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
        $isNewUser = $user === null;

        if ($user === null) {
            $user = User::create([
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'password' => Str::random(48),
            ]);
        }

        $request->session()->regenerate();
        $source = $isNewUser ? 'register' : 'login';
        $purpose = $isNewUser ? 'registration' : 'google_login';
        $request->session()->put([
            'email_verification_user_id' => $user->getKey(),
            'email_verification_purpose' => $purpose,
            'email_verification_source' => $source,
            'email_verification_email' => $email,
        ]);
        $verificationService->issue($user, $email, $purpose);

        return redirect()->route('email.verification.show');
    }

    public function showRegister(): View
    {
        return view('auth.index', ['activeTab' => 'daftar']);
    }

    public function register(Request $request, EmailVerificationService $verificationService): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($data);
        $request->session()->regenerate();
        $request->session()->put([
            'email_verification_user_id' => $user->getKey(),
            'email_verification_purpose' => 'registration',
            'email_verification_source' => 'register',
            'email_verification_email' => $user->email,
        ]);
        $verificationService->issue($user, $user->email, 'registration');

        return redirect()->route('email.verification.show');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index');
    }

    private function googleLoginConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }
}
