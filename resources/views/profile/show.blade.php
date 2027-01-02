@extends('layouts.app')

@section('title', __('Profil Pelanggan'))

@section('content')
    <div class="profile-page">
        <aside class="profile-sidebar-card">
            <div class="profile-identity">
                <span class="profile-avatar" aria-hidden="true">{{ str($user->name)->explode(' ')->take(2)->map(fn (string $part): string => mb_substr($part, 0, 1))->implode('') }}</span>
                <div>
                    <h1>{{ $user->name }}</h1>
                    <p>{{ $user->email }}</p>
                    <span class="member-badge"><span class="material-symbols-outlined" aria-hidden="true">person</span>{{ __('Akun Pelanggan') }}</span>
                </div>
            </div>

            <nav class="profile-nav" aria-label="{{ __('Navigasi profil') }}">
                <details class="profile-nav-group" open>
                    <summary>{{ __('Kotak Masuk') }}</summary>
                    <div class="profile-nav-links">
                        <button type="button" data-profile-target="chat" aria-pressed="false">{{ __('Chat') }}</button>
                        <button type="button" data-profile-target="reviews" aria-pressed="false">{{ __('Ulasan') }}</button>
                        <button type="button" data-profile-target="help" aria-pressed="false">{{ __('Pesan Bantuan') }}</button>
                        <button type="button" data-profile-target="complaints" aria-pressed="false">{{ __('Pesanan Dikomplain') }}</button>
                        <button type="button" data-profile-target="updates" aria-pressed="false">{{ __('Update') }}</button>
                    </div>
                </details>

                <details class="profile-nav-group" open>
                    <summary>{{ __('Pembelian') }}</summary>
                    <div class="profile-nav-links">
                        <button type="button" data-profile-target="pending-orders" aria-pressed="false">{{ __('Menunggu Pembayaran') }} <span>{{ $pendingOrders->count() }}</span></button>
                        <button type="button" data-profile-target="transactions" aria-pressed="false">{{ __('Daftar Transaksi') }}</button>
                    </div>
                </details>

                <details class="profile-nav-group" open>
                    <summary>{{ __('Profil Saya') }}</summary>
                    <div class="profile-nav-links">
                        <details class="profile-nav-subgroup" open>
                            <summary>{{ __('Data Diri & Preferensi') }}<span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
                            <div class="profile-nav-sub-links">
                                <button class="is-active" type="button" data-profile-target="overview" aria-pressed="true">{{ __('Data Diri') }}</button>
                                <button type="button" data-profile-target="loyalty" aria-pressed="false">{{ __('Loyalitas & Progres Tier') }}</button>
                                <button type="button" data-profile-target="security" aria-pressed="false">{{ __('Keamanan & Status Akun') }}</button>
                            </div>
                        </details>
                        <button type="button" data-profile-target="wishlist" aria-pressed="false">{{ __('Wishlist') }}</button>
                        <button type="button" data-profile-target="outlet-favorites" aria-pressed="false">{{ __('Toko Favorit') }}</button>
                        <button type="button" data-profile-target="settings" aria-pressed="false">{{ __('Pengaturan') }}</button>
                    </div>
                </details>
            </nav>

            <div class="profile-sidebar-bottom">
                <span>{{ __(':count pesanan terakhir ditampilkan', ['count' => $orders->count()]) }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="drawer-logout" type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span>{{ __('Keluar dari Akun') }}</button>
                </form>
            </div>
        </aside>

        <div class="profile-main-column">
            <section id="data-diri" class="profile-card" data-profile-panel="overview">
                <header class="profile-card-header">
                    <div><p class="eyebrow">{{ __('PROFIL SAYA') }}</p><h2>{{ __('Data Diri & Preferensi') }}</h2><p>{{ __('Informasi ini digunakan untuk konfirmasi pesanan Anda.') }}</p></div>
                    <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                </header>
                <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                    @csrf
                    @method('PUT')
                    <label>{{ __('Nama lengkap') }}<input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="120" required></label>
                    <label>
                        <span class="profile-field-heading">
                            <span>{{ __('Nomor WhatsApp') }}</span>
                            <span class="profile-state-badge is-pending"><span class="material-symbols-outlined" aria-hidden="true">error</span>{{ __('Belum diverifikasi') }}</span>
                        </span>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" required>
                        <small class="profile-field-help">{{ __('Verifikasi nomor belum tersedia di aplikasi ini.') }}</small>
                    </label>
                    <div class="profile-email-field">
                        <span class="profile-field-heading">
                            <label for="profile-current-email">{{ __('Email terhubung') }}</label>
                            <span class="profile-state-badge {{ $user->email_verified_at ? 'is-verified' : 'is-pending' }}">
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $user->email_verified_at ? 'verified' : 'error' }}</span>
                                {{ $user->email_verified_at ? __('Terverifikasi') : __('Belum diverifikasi') }}
                            </span>
                        </span>
                        <input id="profile-current-email" type="email" value="{{ $user->email }}" readonly>
                        <div class="profile-email-actions">
                            @if ($user->email_verified_at === null)
                                <a class="text-action" href="{{ route('email.verification.show') }}">{{ __('Verifikasi email') }}</a>
                            @endif
                            <button class="text-action" type="button" data-email-change-open>{{ __('Ubah email') }}</button>
                        </div>
                    </div>
                    <label>{{ __('Preferensi takaran gula') }}<select name="sugar_preference"><option value="normal" @selected(old('sugar_preference', $user->sugar_preference) === 'normal')>{{ __('Normal (100%)') }}</option><option value="less" @selected(old('sugar_preference', $user->sugar_preference) === 'less')>{{ __('Less Sugar (50%)') }}</option></select></label>
                    <div class="profile-form-actions"><button class="button button-primary" type="submit">{{ __('Simpan Perubahan') }}</button></div>
                </form>
            </section>

            <section class="profile-card" data-profile-panel="overview loyalty">
                <header class="profile-card-header">
                    <div><p class="eyebrow">{{ __('PROGRAM PELANGGAN') }}</p><h2>{{ __('Loyalitas & Progres Tier') }}</h2><p>{{ __('Pantau saldo poin dan status keanggotaan.') }}</p></div>
                </header>
                <div class="profile-loyalty-progress">
                    <div class="profile-loyalty-heading">
                        <div><strong>—</strong><span>{{ __('Saldo poin') }}</span></div>
                        <span class="profile-state-badge is-pending"><span class="material-symbols-outlined" aria-hidden="true">info</span>{{ __('Belum tersedia') }}</span>
                    </div>
                    <div class="profile-progress-track" role="progressbar" aria-label="{{ __('Progres loyalitas') }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-valuetext="{{ __('Belum tersedia') }}"><span></span></div>
                    <div class="profile-progress-caption"><span>{{ __('Program loyalitas belum aktif') }}</span><strong>—</strong></div>
                </div>
                <p class="profile-loyalty-note">{{ __('Poin dan tier belum dilacak di akun ini. Progres akan diperbarui ketika program loyalitas tersedia.') }}</p>
                <div class="profile-stat-grid">
                    <article><span>{{ __('Total pesanan') }}</span><strong>{{ $orderCount }}</strong><small>{{ __('Pesanan tercatat di akun') }}</small></article>
                    <article><span>{{ __('Pesanan selesai') }}</span><strong>{{ $completedOrderCount }}</strong><small>{{ __('Transaksi berstatus selesai') }}</small></article>
                    <article><span>{{ __('Menunggu pembayaran') }}</span><strong>{{ $pendingOrders->count() }}</strong><small>{{ __('Pesanan yang perlu dibayar') }}</small></article>
                </div>
            </section>

            <section class="profile-card" data-profile-panel="overview security">
                <header class="profile-card-header"><div><p class="eyebrow">{{ __('STATUS AKUN') }}</p><h2>{{ __('Keamanan & Status Akun') }}</h2><p>{{ __('Ringkasan informasi akun yang tersimpan.') }}</p></div></header>
                <div class="profile-security-grid">
                    <article>
                        <span>{{ __('Email terhubung') }}</span>
                        <div class="profile-state-badge {{ $user->email_verified_at ? 'is-verified' : 'is-pending' }}">
                            <span class="material-symbols-outlined" aria-hidden="true">{{ $user->email_verified_at ? 'verified' : 'error' }}</span>
                            {{ $user->email_verified_at ? __('Terverifikasi') : __('Belum diverifikasi') }}
                        </div>
                        <small>{{ $user->email }}</small>
                    </article>
                    <article>
                        <span>{{ __('Nomor WhatsApp') }}</span>
                        <div class="profile-state-badge is-pending"><span class="material-symbols-outlined" aria-hidden="true">error</span>{{ __('Belum diverifikasi') }}</div>
                        <small>{{ $user->phone ? __('Verifikasi nomor belum tersedia di aplikasi ini.') : __('Tambahkan nomor melalui data profil.') }}</small>
                    </article>
                    <article><span>{{ __('Pembaruan profil') }}</span><strong>{{ $user->updated_at->format('d M Y') }}</strong><small>{{ __('Terakhir diperbarui') }}</small></article>
                </div>
                <p class="profile-help-note">{{ __('Koneksi akun Google tidak disimpan sebagai status terpisah. Email hanya ditandai terverifikasi jika waktu verifikasinya tercatat.') }}</p>
            </section>

            <section class="profile-card" data-profile-panel="transactions" hidden>
                <header class="profile-card-header"><div><p class="eyebrow">{{ __('PEMBELIAN') }}</p><h2>{{ __('Riwayat Pesanan Terakhir') }}</h2><p>{{ __('Lihat status dan kode pengambilan pesanan Anda.') }}</p></div><a class="text-action" href="{{ route('orders.index') }}">{{ __('Semua Pesanan') }}</a></header>
                @forelse ($orders as $order)
                    @php
                        $statusLabel = match ($order->status) {
                            'pending_payment' => __('Menunggu Pembayaran'),
                            'processing' => __('Sedang Disiapkan'),
                            'ready' => __('Siap Diambil'),
                            'completed' => __('Selesai'),
                            'cancelled' => __('Dibatalkan'),
                            default => str($order->status)->title(),
                        };
                    @endphp
                    <a class="profile-order-row" href="{{ route('orders.show', $order) }}">
                        <div><div class="order-list-title"><strong>#{{ $order->id }}</strong><span class="status-chip status-{{ $order->status }}">{{ $statusLabel }}</span></div><p>{{ $order->items->pluck('product_name')->join(', ') }}</p></div>
                        <div><strong>{{ 'Rp '.number_format((float) $order->total_amount, 0, ',', '.') }}</strong><span>{{ $order->created_at->format('d M Y') }}</span></div>
                    </a>
                @empty
                    <div class="profile-empty">{{ __('Belum ada transaksi.') }} <a href="{{ route('products.index') }}">{{ __('Lihat menu') }}</a></div>
                @endforelse
            </section>

            <section class="profile-card" data-profile-panel="pending-orders" hidden>
                <header class="profile-card-header"><div><p class="eyebrow">{{ __('PEMBELIAN') }}</p><h2>{{ __('Menunggu Pembayaran') }}</h2><p>{{ __('Pesanan yang masih menunggu konfirmasi pembayaran.') }}</p></div></header>
                @forelse ($pendingOrders as $order)
                    <a class="profile-order-row" href="{{ route('orders.show', $order) }}">
                        <div><div class="order-list-title"><strong>#{{ $order->id }}</strong><span class="status-chip">{{ __('Menunggu Pembayaran') }}</span></div><p>{{ $order->items->pluck('product_name')->join(', ') }}</p></div>
                        <div><strong>{{ 'Rp '.number_format((float) $order->total_amount, 0, ',', '.') }}</strong><span>{{ $order->created_at->format('d M Y') }}</span></div>
                    </a>
                @empty
                    <div class="profile-empty">{{ __('Tidak ada pesanan yang menunggu pembayaran.') }} <a href="{{ route('products.index') }}">{{ __('Lihat menu') }}</a></div>
                @endforelse
            </section>

            <section class="profile-card" data-profile-panel="outlet-favorites" hidden>
                <header class="profile-card-header"><div><p class="eyebrow">{{ __('LOKASI FAVORIT') }}</p><h2>{{ __('Outlet & Alamat Favorit') }}</h2><p>{{ __('Pesanan di aplikasi ini diambil langsung di outlet.') }}</p></div></header>
                <article class="profile-outlet">
                    <span class="material-symbols-outlined" aria-hidden="true">storefront</span>
                    <div><strong>Lapis &amp; Seduh — Senopati</strong><p>Jl. Senopati No. 42, Jakarta Selatan</p><p>{{ __('Setiap hari, 08:00–22:00 WIB') }}</p></div>
                    <a class="button button-outline" href="https://www.google.com/maps/search/?api=1&amp;query=Jl.+Senopati+No.+42,+Jakarta+Selatan" target="_blank" rel="noopener noreferrer">{{ __('Buka Peta') }}</a>
                </article>
                <p class="profile-help-note">{{ __('Penyimpanan beberapa alamat atau outlet favorit belum tersedia.') }}</p>
            </section>

            @foreach ([
                'chat' => ['Chat', 'Fitur chat langsung belum tersedia. Untuk pertanyaan pesanan, lihat detail transaksi atau informasi outlet.'],
                'reviews' => ['Ulasan', 'Belum ada ulasan yang tersimpan untuk akun ini. Jelajahi menu untuk melihat detail produk.'],
                'help' => ['Pesan Bantuan', 'Pengiriman tiket bantuan belum tersedia. Anda dapat memeriksa status pesanan atau membuka informasi outlet.'],
                'complaints' => ['Pesanan Dikomplain', 'Belum ada data komplain pesanan pada akun ini. Buka detail pesanan jika perlu meninjau transaksi.'],
                'updates' => ['Update', 'Belum ada pembaruan khusus untuk akun ini. Status terbaru tersedia pada halaman transaksi.'],
                'wishlist' => ['Wishlist', 'Penyimpanan wishlist belum tersedia. Anda tetap dapat melihat semua minuman dan dessert di menu.'],
            ] as $panel => [$heading, $message])
                <section class="profile-card profile-message-panel" data-profile-panel="{{ $panel }}" hidden>
                    <header class="profile-card-header"><div><p class="eyebrow">{{ __('AKUN PELANGGAN') }}</p><h2>{{ __($heading) }}</h2></div></header>
                    <div class="profile-empty-state">
                        <span class="material-symbols-outlined" aria-hidden="true">info</span>
                        <p>{{ __($message) }}</p>
                        @if ($panel === 'reviews' || $panel === 'wishlist')
                            <a class="button button-primary" href="{{ route('products.index') }}">{{ __('Jelajahi Menu') }}</a>
                        @elseif ($panel === 'chat' || $panel === 'help')
                            <a class="button button-primary" href="{{ route('home') }}#lokasi-outlet">{{ __('Informasi Outlet') }}</a>
                        @elseif ($panel === 'complaints')
                            <a class="button button-primary" href="{{ route('orders.index') }}">{{ __('Daftar Transaksi') }}</a>
                        @elseif ($panel === 'updates')
                            <a class="button button-primary" href="{{ route('orders.index') }}">{{ __('Lacak Pesanan') }}</a>
                        @endif
                    </div>
                </section>
            @endforeach

            <section class="profile-card" data-profile-panel="settings" hidden>
                <header class="profile-card-header"><div><p class="eyebrow">{{ __('PREFERENSI') }}</p><h2>{{ __('Pengaturan Akun') }}</h2><p>{{ __('Kelola bahasa dan preferensi profil Anda.') }}</p></div></header>
                <div class="profile-settings-row">
                    <div><strong>{{ __('Pilihan bahasa') }}</strong><p>{{ __('Bahasa yang digunakan pada aplikasi.') }}</p></div>
                    <div class="profile-locale-controls" role="group" aria-label="{{ __('Pilihan bahasa') }}">
                        @foreach (['id' => 'ID', 'en' => 'EN'] as $locale => $label)
                            <form action="{{ route('locale.update', $locale) }}" method="POST">
                                @csrf
                                <button type="submit" aria-pressed="{{ app()->getLocale() === $locale ? 'true' : 'false' }}">{{ $label }}</button>
                            </form>
                        @endforeach
                    </div>
                </div>
                <a class="text-action" href="{{ route('profile.show') }}#data-diri">{{ __('Ubah data diri dan preferensi gula') }}</a>
            </section>
        </div>
    </div>

    <dialog class="site-modal email-change-dialog" aria-labelledby="email-change-title" data-email-change-dialog @if ($errors->has('email')) data-auto-open-modal @endif>
        <div class="site-modal-heading">
            <div>
                <span class="section-eyebrow">{{ __('PENGATURAN AKUN') }}</span>
                <h2 id="email-change-title">{{ __('Ubah alamat email') }}</h2>
            </div>
            <button class="icon-button" type="button" aria-label="{{ __('Tutup') }}" data-email-change-close>
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>
        <p class="email-verification-copy">{{ __('Kami akan mengirim kode verifikasi ke alamat email baru. Email akun hanya berubah setelah kode yang benar dimasukkan.') }}</p>
        <form action="{{ route('profile.email.update') }}" method="POST" class="email-verification-form">
            @csrf
            <label for="profile-new-email">{{ __('Alamat email baru') }}</label>
            <input id="profile-new-email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" maxlength="255" required>
            <button class="button button-primary button-wide" type="submit">{{ __('Kirim kode verifikasi') }}</button>
        </form>
    </dialog>

    @if ($openEmailVerificationDialog)
        @include('partials.email-verification-dialog', [
            'verificationEmail' => $pendingVerificationEmail ?? $emailVerificationCode?->email ?? $user->email,
            'verificationPurpose' => session('email_verification_purpose', 'email_change'),
        ])
    @endif
@endsection
