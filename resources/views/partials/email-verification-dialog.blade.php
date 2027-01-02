<dialog class="site-modal email-verification-dialog" aria-labelledby="email-verification-title" data-email-verification-dialog @if ($verificationPurpose === 'email_change') data-email-verification-closable @endif data-auto-open-modal>
    <div class="site-modal-heading">
        <div>
            <span class="section-eyebrow">{{ __('VERIFIKASI AKUN') }}</span>
            <h2 id="email-verification-title">{{ __('Verifikasi Alamat Email Kamu') }}</h2>
        </div>
        @if ($verificationPurpose === 'email_change')
            <button class="icon-button" type="button" aria-label="{{ __('Tutup') }}" data-email-verification-close>
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        @else
            <span class="email-verification-icon-wrap">
                <span class="material-symbols-outlined email-verification-icon" aria-hidden="true">mark_email_unread</span>
            </span>
        @endif
    </div>
    <p class="email-verification-copy">
        {{ __('Kami mengirim kode verifikasi ke') }}
        <strong class="email-verification-address">{{ $verificationEmail }}</strong>.
        {{ __('Masukkan kode 6 digit untuk mengaktifkan akun. Kode berlaku selama 5 menit.') }}
    </p>
    @if (session('status'))
        <div class="alert success" role="status">{{ session('status') }}</div>
    @endif
    <form action="{{ route('email.verification.verify') }}" method="POST" class="email-verification-form">
        @csrf
        <label for="email-verification-code">
            <span class="material-symbols-outlined" aria-hidden="true">pin</span>
            {{ __('Kode verifikasi') }}
        </label>
        <input
            id="email-verification-code"
            class="email-verification-code-input"
            type="text"
            name="code"
            inputmode="numeric"
            autocomplete="one-time-code"
            pattern="[0-9]{6}"
            minlength="6"
            maxlength="6"
            placeholder="000000"
            value="{{ old('code') }}"
            aria-describedby="email-verification-help"
            required
            autofocus
        >
        @error('code')
            <span class="field-error" role="alert">{{ $message }}</span>
        @enderror
        <small id="email-verification-help">
            <span class="material-symbols-outlined" aria-hidden="true">shield_lock</span>
            {{ __('Jangan bagikan kode ini kepada siapa pun.') }}
        </small>
        <button class="button button-primary button-wide" type="submit">
            <span class="material-symbols-outlined" aria-hidden="true">verified_user</span>
            {{ __('Verifikasi Email') }}
        </button>
    </form>
    <form action="{{ route('email.verification.resend') }}" method="POST" class="email-verification-resend">
        @csrf
        <p>
            <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
            <span>{{ __('Kode kedaluwarsa?') }} {{ __('Minta kode baru yang berlaku selama 5 menit.') }}</span>
        </p>
        <button class="text-action" type="submit">
            <span class="material-symbols-outlined" aria-hidden="true">refresh</span>
            {{ __('Kirim ulang kode') }}
        </button>
    </form>
</dialog>
