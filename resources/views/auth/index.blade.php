@extends('layouts.app')

@section('title', 'Masuk & Daftar')

@section('auth-content')
    <div class="auth-shell">
        <section class="auth-hero">
            <div class="auth-hero-copy">
                <span class="design-badge"><span class="material-symbols-outlined" aria-hidden="true">eco</span>Pesan Online &amp; Ambil di Kasir</span>
                <h1>Seduhan matcha &amp; dessert hangat, siap tanpa antre.</h1>
                <p>Masuk atau daftar untuk memilih racikan favorit, membayar secara praktis, dan memantau kode pengambilan pesanan Anda.</p>
            </div>
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrBbC0MqiSCVFhaurkEq9GVzkKlufdHWyUG6PTBa0pK6cp2HvcNtibRNMGGpVEdXBi5kxZCMp71hKgvmh-1QtZzfBYJLp86t-0hBAA7e4Ovnaokpu5h7yQIpLxkamIZMzsD8VsMsFfWRH5tsPoXuPdOqnPfWOCsg391MMReIonntdrbwz5QUcMJNH8mCPGBFtNIr4gS_hrZfQvyL7oT83fGK-J1H2VVBozBkMx0ARY24t-lXNcijrrG_1KXqs7Y8" alt="Minuman matcha dan dessert artisan di meja kedai" class="auth-hero-image">
        </section>

        <main class="auth-main">
            <div class="auth-columns">
                <aside class="auth-benefits">
                    <p class="eyebrow">LEBIH MUDAH, LEBIH NIKMAT</p>
                    <h2>Kenapa daftar di Lapis &amp; Seduh?</h2>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">schedule</span>
                        <div><h3>Pesan Tanpa Antre</h3><p>Pilih menu dan selesaikan pesanan sebelum tiba di outlet.</p></div>
                    </article>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">qr_code_2</span>
                        <div><h3>Ambil dengan Kode</h3><p>Pantau status pesanan dan tunjukkan kode pengambilan kepada kasir.</p></div>
                    </article>
                    <article class="benefit-item">
                        <span class="benefit-icon material-symbols-outlined" aria-hidden="true">loyalty</span>
                        <div><h3>Preferensi Tersimpan</h3><p>Gunakan profil untuk menyimpan kontak dan preferensi minuman.</p></div>
                    </article>
                </aside>

                <section class="auth-card">
                    <div class="auth-card-top">
                        <div class="auth-tabs" role="tablist" aria-label="Mode autentikasi">
                            <button type="button" role="tab" id="auth-tab-login" aria-controls="auth-panel-login" data-auth-tab="masuk" @if ($activeTab === 'masuk') aria-selected="true" @else aria-selected="false" @endif>Masuk</button>
                            <button type="button" role="tab" id="auth-tab-register" aria-controls="auth-panel-register" data-auth-tab="daftar" @if ($activeTab === 'daftar') aria-selected="true" @else aria-selected="false" @endif>Daftar Baru</button>
                        </div>
                        <span class="auth-label">Akun Pelanggan</span>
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
                            <input id="login-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                            <label for="login-password">Kata sandi</label>
                            <input id="login-password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                            <label class="check-line"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
                            <button class="button button-primary button-wide" type="submit">Masuk ke Akun</button>
                        </form>
                        <p class="auth-switch-hint">Belum punya akun? <button type="button" data-auth-tab="daftar">Daftar baru</button></p>
                    </section>

                    <section id="auth-panel-register" role="tabpanel" aria-labelledby="auth-tab-register" data-auth-panel="daftar" @if ($activeTab !== 'daftar') hidden @endif>
                        <header class="auth-panel-heading">
                            <h2>Buat akun pelanggan baru</h2>
                            <p>Isi data berikut untuk mulai memesan.</p>
                        </header>
                        <form action="{{ route('register.store') }}" method="POST" class="design-form">
                            @csrf
                            <label for="register-name">Nama lengkap</label>
                            <input id="register-name" name="name" type="text" value="{{ old('name') }}" placeholder="Contoh: Nadia Putri" autocomplete="name" maxlength="120" required>
                            <label for="register-phone">Nomor WhatsApp</label>
                            <input id="register-phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="0812-3456-7890" autocomplete="tel" maxlength="30" required>
                            <label for="register-email">Alamat email</label>
                            <input id="register-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                            <label for="register-password">Buat kata sandi</label>
                            <input id="register-password" name="password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                            <label for="register-password-confirmation">Ulangi kata sandi</label>
                            <input id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                            <button class="button button-primary button-wide" type="submit">Buat Akun Pelanggan</button>
                        </form>
                        <p class="auth-switch-hint">Sudah punya akun? <button type="button" data-auth-tab="masuk">Masuk</button></p>
                    </section>
                </section>
            </div>
        </main>
        <footer class="auth-footer"><span>© {{ date('Y') }} Lapis &amp; Seduh</span><span>Kedai Minuman &amp; Dessert · Senopati, Jakarta</span></footer>
    </div>
@endsection
