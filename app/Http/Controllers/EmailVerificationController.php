<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function show(Request $request, EmailVerificationService $verificationService): View|RedirectResponse
    {
        $user = $this->resolveUser($request);

        if ($user === null && $request->filled('user')) {
            abort_unless($request->hasValidSignature(), 403);

            $user = User::query()->find($request->query('user'));
            $verification = $user === null ? null : $verificationService->pendingFor($user);

            if ($user !== null && $verification !== null && in_array($verification->purpose, ['registration', 'google_login'], true)) {
                $request->session()->put([
                    'email_verification_user_id' => $user->getKey(),
                    'email_verification_purpose' => $verification->purpose,
                    'email_verification_source' => $verification->purpose === 'registration' ? 'register' : 'login',
                    'email_verification_email' => $verification->email,
                ]);
            } else {
                $user = null;
            }
        }

        if ($user === null) {
            return redirect()->route('login')->withErrors([
                'email' => __('Silakan masuk untuk meminta kode verifikasi email.'),
            ]);
        }

        $verification = $verificationService->pendingFor($user);
        $purpose = $verification?->purpose
            ?? $request->session()->get('email_verification_purpose', 'registration');

        if ($user->email_verified_at !== null && ! in_array($purpose, ['email_change', 'google_login'], true)) {
            return redirect()->route('home');
        }

        if ($purpose === 'email_change') {
            if ($request->user() instanceof User) {
                return redirect()->route('profile.show')->with('email_verification_code_sent', true);
            }

            return redirect()->route('login');
        }

        return view('auth.index', [
            'activeTab' => $request->session()->get('email_verification_source') === 'register' ? 'daftar' : 'masuk',
            'verificationUser' => $user,
            'verificationCode' => $verification,
            'verificationEmail' => $verification?->email
                ?? $request->session()->get('email_verification_email', $user->email),
            'verificationPurpose' => $purpose,
        ]);
    }

    public function verify(Request $request, EmailVerificationService $verificationService): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);
        $user = $this->resolveUser($request);

        if ($user === null) {
            return redirect()->route('login');
        }

        $verification = $verificationService->pendingFor($user);
        $purpose = $verification?->purpose
            ?? $request->session()->get('email_verification_purpose', 'registration');

        if ($purpose === 'email_change' && ! ($request->user() instanceof User)) {
            abort(403);
        }

        $verifiedPurpose = $verificationService->verify($user, $validated['code']);

        if ($verifiedPurpose === null) {
            $redirect = $purpose === 'email_change'
                ? redirect()->route('profile.show')->with('email_verification_code_sent', true)
                : redirect()->route('email.verification.show');

            return $redirect->withErrors([
                'code' => __('Kode verifikasi tidak valid atau sudah kedaluwarsa. Kirim kode baru dan coba lagi.'),
            ]);
        }

        $source = $request->session()->get('email_verification_source', 'login');
        $request->session()->forget([
            'email_verification_user_id',
            'email_verification_purpose',
            'email_verification_source',
            'email_verification_email',
            'email_verification_code_sent',
        ]);

        if ($verifiedPurpose === 'email_change') {
            return redirect()->route('profile.show')->with('success', __('Alamat email berhasil diperbarui dan diverifikasi.'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        $destination = match ($source) {
            'register' => route('home'),
            'profile' => route('profile.show'),
            default => route('products.index'),
        };

        return redirect()->intended($destination);
    }

    public function resend(Request $request, EmailVerificationService $verificationService): RedirectResponse
    {
        $user = $this->resolveUser($request);

        if ($user === null) {
            return redirect()->route('login');
        }

        $verification = $verificationService->pendingFor($user);
        $purpose = $request->session()->get(
            'email_verification_purpose',
            $verification?->purpose ?? 'registration',
        );

        if ($purpose === 'email_change' && ! ($request->user() instanceof User)) {
            abort(403);
        }

        $email = $purpose === 'email_change'
            ? ($request->session()->get('email_verification_email') ?? $verification?->email)
            : $user->email;

        if (! is_string($email) || $email === '') {
            return redirect()->route('profile.show')->withErrors([
                'email' => __('Masukkan alamat email baru sebelum meminta kode verifikasi.'),
            ]);
        }

        $verificationService->issue($user, $email, $purpose);
        $request->session()->put([
            'email_verification_user_id' => $user->getKey(),
            'email_verification_purpose' => $purpose,
            'email_verification_email' => $email,
        ]);

        $redirect = $purpose === 'email_change'
            ? redirect()->route('profile.show')->with('email_verification_code_sent', true)
            : redirect()->route('email.verification.show');

        return $redirect->with('status', __('Kode verifikasi baru telah dikirim.'));
    }

    public function requestEmailChange(Request $request, EmailVerificationService $verificationService): RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(403);
        }

        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->getKey()),
            ],
        ]);

        if ($validated['email'] === Str::lower($user->email)) {
            return redirect()->route('profile.show')->with('success', __('Alamat email ini sudah terhubung ke akun Anda.'));
        }

        $purpose = $user->email_verified_at === null ? 'registration' : 'email_change';
        $verificationService->issue($user, $validated['email'], $purpose);
        $request->session()->put([
            'email_verification_user_id' => $user->getKey(),
            'email_verification_purpose' => $purpose,
            'email_verification_source' => 'profile',
            'email_verification_email' => $validated['email'],
        ]);

        return redirect()->route('profile.show')
            ->with('status', __('Kode verifikasi dikirim ke alamat email baru.'))
            ->with('email_verification_code_sent', true);
    }

    private function resolveUser(Request $request): ?User
    {
        $authenticatedUser = $request->user();

        if ($authenticatedUser instanceof User) {
            return $authenticatedUser;
        }

        $pendingUserId = $request->session()->get('email_verification_user_id');

        return is_numeric($pendingUserId)
            ? User::query()->find($pendingUserId)
            : null;
    }
}
