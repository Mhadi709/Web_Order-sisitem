@extends('layouts.app')

@section('title', __('Masuk & Daftar Pelanggan'))

@section('auth-content')
    <div class="auth-shell">
        <section class="auth-hero">
            <div class="auth-hero-copy">
                <span class="design-badge"><span class="material-symbols-outlined" aria-hidden="true">eco</span>{{ __('Pesan Online & Ambil di Kasir') }}</span>
                <h1>{{ __('Seduhan matcha & dessert hangat, siap tanpa antre.') }}</h1>
                <p>{{ __('Masuk atau daftar akun pelanggan untuk memilih minuman signature, bayar praktis, dan pantau kode pengambilan pesanan Anda.') }}</p>
            </div>
            <img src="{{ asset('images/design/hero-artisan-table.jpg') }}" alt="Iced ceremonial matcha latte, minuman cokelat artisan, dan Basque burnt cheesecake di atas meja linen" class="auth-hero-image">
        </section>

        <main class="auth-main">
            <div class="auth-columns">
                <aside class="auth-benefits">
                    <h2>{{ __('Kenapa daftar di Lapis & Seduh?') }}</h2>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">qr_code_2</span>
                        <div><h3>{{ __('Kode Pengambilan Otomatis') }}</h3><p>{{ __('Kode unik muncul saat pesanan siap untuk ditunjukkan kepada kasir.') }}</p></div>
                    </article>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">notifications_active</span>
                        <div><h3>{{ __('Lacak Status Pesanan') }}</h3><p>{{ __('Pantau pesanan sejak dikonfirmasi hingga siap diambil di outlet.') }}</p></div>
                    </article>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">tune</span>
                        <div><h3>{{ __('Preferensi Tersimpan') }}</h3><p>{{ __('Simpan nomor WhatsApp dan pilihan takaran gula di profil Anda.') }}</p></div>
                    </article>
                </aside>

                <section class="auth-card">
                    <div class="auth-card-top">
                        <div class="auth-tabs" role="tablist" aria-label="{{ __('Mode autentikasi pelanggan') }}">
                            <button type="button" role="tab" id="auth-tab-login" aria-controls="auth-panel-login" data-auth-tab="masuk" @if ($activeTab === 'masuk') aria-selected="true" @else aria-selected="false" @endif>{{ __('Masuk') }}</button>
                            <button type="button" role="tab" id="auth-tab-register" aria-controls="auth-panel-register" data-auth-tab="daftar" @if ($activeTab === 'daftar') aria-selected="true" @else aria-selected="false" @endif>{{ __('Daftar Baru') }}</button>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert error" role="alert">
                            <strong>{{ __('Mohon periksa kembali data Anda.') }}</strong>
                            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <section id="auth-panel-login" role="tabpanel" aria-labelledby="auth-tab-login" data-auth-panel="masuk" @if ($activeTab !== 'masuk') hidden @endif>
                        <header class="auth-panel-heading">
                            <h2>{{ __('Selamat datang kembali') }}</h2>
                            <p>{{ __('Masuk dengan email yang terdaftar untuk memesan.') }}</p>
                        </header>
                        <a class="button button-google button-wide" href="{{ route('login.google') }}">
                            <svg class="google-mark" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"></path>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"></path>
                                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"></path>
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"></path>
                            </svg>
                            {{ __('Masuk dengan Google') }}
                        </a>
                        <div class="auth-divider"><span>{{ __('atau lanjutkan dengan') }}</span></div>
                        <form action="{{ route('login.store') }}" method="POST" class="design-form">
                            @csrf
                            <label for="login-email">{{ __('Alamat email') }}</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                                <input id="login-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                            </div>
                            <label for="login-password">{{ __('Kata sandi') }}</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">lock</span>
                                <input id="login-password" name="password" type="password" placeholder="{{ __('Masukkan kata sandi') }}" autocomplete="current-password" required>
                                <button type="button" class="password-toggle" aria-label="{{ __('Tampilkan kata sandi') }}" data-label-show="{{ __('Tampilkan kata sandi') }}" data-label-hide="{{ __('Sembunyikan kata sandi') }}" data-password-toggle="login-password"><span class="material-symbols-outlined" aria-hidden="true">visibility</span></button>
                            </div>
                            <label class="check-line"><input type="checkbox" name="remember" value="1"> {{ __('Ingat saya di perangkat ini') }}</label>
                            <button class="button button-primary button-wide" type="submit">{{ __('Masuk ke Akun') }}</button>
                        </form>
                        <p class="auth-switch-hint">{{ __('Belum punya akun?') }} <button type="button" data-auth-tab="daftar">{{ __('Daftar baru') }}</button></p>
                    </section>

                    <section id="auth-panel-register" role="tabpanel" aria-labelledby="auth-tab-register" data-auth-panel="daftar" @if ($activeTab !== 'daftar') hidden @endif>
                        <header class="auth-panel-heading">
                            <h2>{{ __('Buat akun pelanggan baru') }}</h2>
                            <p>{{ __('Lengkapi data diri untuk mulai memesan.') }}</p>
                        </header>
                        <a class="button button-google button-wide" href="{{ route('login.google') }}">
                            <svg class="google-mark" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"></path>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"></path>
                                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"></path>
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"></path>
                            </svg>
                            {{ __('Lanjutkan dengan Google') }}
                        </a>
                        <div class="auth-divider"><span>{{ __('atau daftar dengan') }}</span></div>
                        <form action="{{ route('register.store') }}" method="POST" class="design-form">
                            @csrf
                            <div class="auth-register-grid">
                            <div class="auth-register-field"><label for="register-name">{{ __('Nama lengkap') }}</label><input id="register-name" name="name" type="text" value="{{ old('name') }}" placeholder="{{ __('Contoh: Nadia Putri') }}" autocomplete="name" maxlength="120" required></div>
                            <div class="auth-register-field"><label for="register-phone">{{ __('Nomor WhatsApp') }}</label><input id="register-phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="0812-3456-7890" autocomplete="tel" maxlength="30" required></div>
                            </div>
                            <label for="register-email">{{ __('Alamat email') }}</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                                <input id="register-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                            </div>
                            <label for="register-password">{{ __('Buat kata sandi') }}</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">lock</span>
                                <input id="register-password" name="password" type="password" placeholder="{{ __('Minimal 8 karakter') }}" autocomplete="new-password" required>
                                <button type="button" class="password-toggle" aria-label="{{ __('Tampilkan kata sandi') }}" data-label-show="{{ __('Tampilkan kata sandi') }}" data-label-hide="{{ __('Sembunyikan kata sandi') }}" data-password-toggle="register-password"><span class="material-symbols-outlined" aria-hidden="true">visibility</span></button>
                            </div>
                            <label for="register-password-confirmation">{{ __('Ulangi kata sandi') }}</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">lock</span>
                                <input id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                                <button type="button" class="password-toggle" aria-label="{{ __('Tampilkan kata sandi') }}" data-label-show="{{ __('Tampilkan kata sandi') }}" data-label-hide="{{ __('Sembunyikan kata sandi') }}" data-password-toggle="register-password-confirmation"><span class="material-symbols-outlined" aria-hidden="true">visibility</span></button>
                            </div>
                            <button class="button button-primary button-wide" type="submit">{{ __('Buat Akun Pelanggan') }}</button>
                        </form>
                        <p class="auth-switch-hint">{{ __('Sudah punya akun?') }} <button type="button" data-auth-tab="masuk">{{ __('Masuk') }}</button></p>
                    </section>
                </section>
                @isset($verificationUser)
                    @include('partials.email-verification-dialog')
                @endisset
            </div>
        </main>
        @include('partials.site-footer')
    </div>
@endsection
