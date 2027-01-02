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
                        <div class="auth-divider"><span>{{ __('atau lanjutkan dengan') }}</span></div>
                        <a class="button button-google button-wide" href="{{ route('login.google') }}">
                            <span class="google-mark" aria-hidden="true">G</span>
                            {{ __('Masuk dengan Google') }}
                        </a>
                        <p class="auth-switch-hint">{{ __('Belum punya akun?') }} <button type="button" data-auth-tab="daftar">{{ __('Daftar baru') }}</button></p>
                    </section>

                    <section id="auth-panel-register" role="tabpanel" aria-labelledby="auth-tab-register" data-auth-panel="daftar" @if ($activeTab !== 'daftar') hidden @endif>
                        <header class="auth-panel-heading">
                            <h2>{{ __('Buat akun pelanggan baru') }}</h2>
                            <p>{{ __('Lengkapi data diri untuk mulai memesan.') }}</p>
                        </header>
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
                            <input id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                            <button class="button button-primary button-wide" type="submit">{{ __('Buat Akun Pelanggan') }}</button>
                        </form>
                        <div class="auth-divider"><span>{{ __('atau daftar dengan') }}</span></div>
                        <a class="button button-google button-wide" href="{{ route('login.google') }}">
                            <span class="google-mark" aria-hidden="true">G</span>
                            {{ __('Lanjutkan dengan Google') }}
                        </a>
                        <p class="auth-switch-hint">{{ __('Sudah punya akun?') }} <button type="button" data-auth-tab="masuk">{{ __('Masuk') }}</button></p>
                    </section>
                </section>
            </div>
        </main>
        @include('partials.site-footer')
    </div>
@endsection
