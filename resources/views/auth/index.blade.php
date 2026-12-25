@extends('layouts.app')

@section('title', 'Masuk & Daftar Pelanggan')

@section('auth-content')
    <div class="auth-shell">
        <section class="auth-hero">
            <div class="auth-hero-copy">
                <span class="design-badge"><span class="material-symbols-outlined" aria-hidden="true">eco</span>Pesan Online &amp; Ambil di Kasir</span>
                <h1>Seduhan matcha &amp; dessert hangat, siap tanpa antre.</h1>
                <p>Masuk atau daftar akun pelanggan untuk memilih minuman signature, bayar praktis, dan pantau kode pengambilan pesanan Anda.</p>
            </div>
            <img src="{{ asset('images/design/hero-artisan-table.jpg') }}" alt="Iced ceremonial matcha latte, minuman cokelat artisan, dan Basque burnt cheesecake di atas meja linen" class="auth-hero-image">
        </section>

        <main class="auth-main">
            <div class="auth-columns">
                <aside class="auth-benefits">
                    <h2>Kenapa daftar di Lapis &amp; Seduh?</h2>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">qr_code_2</span>
                        <div><h3>Kode Pengambilan Otomatis</h3><p>Kode unik muncul saat pesanan siap untuk ditunjukkan kepada kasir.</p></div>
                    </article>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">notifications_active</span>
                        <div><h3>Lacak Status Pesanan</h3><p>Pantau pesanan sejak dikonfirmasi hingga siap diambil di outlet.</p></div>
                    </article>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">tune</span>
                        <div><h3>Preferensi Tersimpan</h3><p>Simpan nomor WhatsApp dan pilihan takaran gula di profil Anda.</p></div>
                    </article>
                </aside>

                <section class="auth-card">
                    <div class="auth-card-top">
                        <div class="auth-tabs" role="tablist" aria-label="Mode autentikasi pelanggan">
                            <button type="button" role="tab" id="auth-tab-login" aria-controls="auth-panel-login" data-auth-tab="masuk" @if ($activeTab === 'masuk') aria-selected="true" @else aria-selected="false" @endif>Masuk</button>
                            <button type="button" role="tab" id="auth-tab-register" aria-controls="auth-panel-register" data-auth-tab="daftar" @if ($activeTab === 'daftar') aria-selected="true" @else aria-selected="false" @endif>Daftar Baru</button>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert error" role="alert">
                            <strong>Mohon periksa kembali data Anda.</strong>
                            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <section id="auth-panel-login" role="tabpanel" aria-labelledby="auth-tab-login" data-auth-panel="masuk" @if ($activeTab !== 'masuk') hidden @endif>
                        <header class="auth-panel-heading">
                            <h2>Selamat datang kembali</h2>
                            <p>Masuk dengan email yang terdaftar untuk memesan.</p>
                        </header>
                        <form action="{{ route('login.store') }}" method="POST" class="design-form">
                            @csrf
                            <label for="login-email">Alamat email</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                                <input id="login-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                            </div>
                            <label for="login-password">Kata sandi</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">lock</span>
                                <input id="login-password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                                <button type="button" class="password-toggle" aria-label="Tampilkan kata sandi" data-password-toggle="login-password"><span class="material-symbols-outlined" aria-hidden="true">visibility</span></button>
                            </div>
                            <label class="check-line"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
                            <button class="button button-primary button-wide" type="submit">Masuk ke Akun</button>
                        </form>
                        <div class="auth-divider"><span>atau lanjutkan dengan</span></div>
                        <a class="button button-google button-wide" href="{{ route('login.google') }}">
                            <span class="google-mark" aria-hidden="true">G</span>
                            Masuk dengan Google
                        </a>
                        <p class="auth-switch-hint">Belum punya akun? <button type="button" data-auth-tab="daftar">Daftar baru</button></p>
                    </section>

                    <section id="auth-panel-register" role="tabpanel" aria-labelledby="auth-tab-register" data-auth-panel="daftar" @if ($activeTab !== 'daftar') hidden @endif>
                        <header class="auth-panel-heading">
                            <h2>Buat akun pelanggan baru</h2>
                            <p>Lengkapi data diri untuk mulai memesan.</p>
                        </header>
                        <form action="{{ route('register.store') }}" method="POST" class="design-form">
                            @csrf
                            <div class="auth-register-grid">
                            <div class="auth-register-field"><label for="register-name">Nama lengkap</label><input id="register-name" name="name" type="text" value="{{ old('name') }}" placeholder="Contoh: Nadia Putri" autocomplete="name" maxlength="120" required></div>
                            <div class="auth-register-field"><label for="register-phone">Nomor WhatsApp</label><input id="register-phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="0812-3456-7890" autocomplete="tel" maxlength="30" required></div>
                            </div>
                            <label for="register-email">Alamat email</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                                <input id="register-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                            </div>
                            <label for="register-password">Buat kata sandi</label>
                            <div class="input-with-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">lock</span>
                                <input id="register-password" name="password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                                <button type="button" class="password-toggle" aria-label="Tampilkan kata sandi" data-password-toggle="register-password"><span class="material-symbols-outlined" aria-hidden="true">visibility</span></button>
                            </div>
                            <label for="register-password-confirmation">Ulangi kata sandi</label>
                            <input id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                            <button class="button button-primary button-wide" type="submit">Buat Akun Pelanggan</button>
                        </form>
                        <div class="auth-divider"><span>atau daftar dengan</span></div>
                        <a class="button button-google button-wide" href="{{ route('login.google') }}">
                            <span class="google-mark" aria-hidden="true">G</span>
                            Lanjutkan dengan Google
                        </a>
                        <p class="auth-switch-hint">Sudah punya akun? <button type="button" data-auth-tab="masuk">Masuk</button></p>
                    </section>
                </section>
            </div>
        </main>
        <footer class="auth-footer">
            <div class="auth-footer-inner">
                <div class="auth-footer-grid">
                    <section class="auth-footer-column auth-footer-brand">
                        <a class="brand" href="{{ route('home') }}">
                            <span class="brand-mark"><span class="material-symbols-outlined" aria-hidden="true">local_cafe</span></span>
                            <span class="auth-footer-brand-copy"><strong>Lapis &amp; Seduh</strong><small>Kedai Minuman &amp; Dessert</small></span>
                        </a>
                        <div class="auth-footer-outlet">
                            <strong>Outlet Senopati</strong>
                            <span>Jl. Senopati No. 42, Jakarta Selatan</span>
                            <span>Buka Setiap Hari · 08:00–22:00 WIB</span>
                        </div>
                        <div class="auth-footer-socials" aria-hidden="true">
                            <span><span class="material-symbols-outlined">photo_camera</span></span>
                            <span><span class="material-symbols-outlined">music_note</span></span>
                            <span><span class="material-symbols-outlined">chat</span></span>
                        </div>
                    </section>

                    <section class="auth-footer-column">
                        <h2>Jelajahi</h2>
                        <ul>
                            <li><a href="{{ route('products.index') }}">Menu (Minuman, Dessert)</a></li>
                            <li><a href="{{ route('home') }}#sorotan-utama">Promo Pilihan</a></li>
                            <li><a href="{{ route('register') }}">Daftar sebagai Pelanggan</a></li>
                            <li><a href="{{ route('home') }}#lokasi-outlet">Lokasi Outlet</a></li>
                        </ul>
                    </section>

                    <section class="auth-footer-column">
                        <h2>Bantuan &amp; Pesanan</h2>
                        <ul>
                            <li><a href="{{ route('home') }}#lokasi-outlet">Informasi Outlet</a></li>
                            <li><a href="{{ route('products.index') }}">Cara Memesan</a></li>
                            <li><a href="{{ route('login') }}">Lacak Pesanan</a></li>
                            <li><a href="{{ route('login') }}">Bantuan Pelanggan</a></li>
                        </ul>
                    </section>

                    <section class="auth-footer-column auth-footer-trust">
                        <h2>Informasi &amp; Keamanan</h2>
                        <span class="auth-footer-trust-badge"><span class="material-symbols-outlined" aria-hidden="true">verified</span>Login Google terverifikasi</span>
                        <p>Pembayaran pada aplikasi demo hanya simulasi.</p>
                        <p>Pesanan diambil langsung di kasir outlet.</p>
                    </section>
                </div>

                <div class="auth-footer-bottom">
                    <span>© {{ date('Y') }} Lapis &amp; Seduh · Kedai Minuman &amp; Dessert</span>
                    <div class="auth-language-switch" role="group" aria-label="Pilihan bahasa">
                        <button type="button" aria-pressed="true">ID</button>
                        <button type="button" disabled aria-label="Bahasa Inggris belum tersedia">EN</button>
                    </div>
                </div>
            </div>
        </footer>
    </div>
@endsection
