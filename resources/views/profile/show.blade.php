@extends('layouts.app')

@section('title', __('Profil Pelanggan'))

@section('content')
    <div class="profile-page">
        <aside class="profile-sidebar-card">
            <div class="profile-identity">
                <span class="profile-avatar"><img src="{{ asset('images/design/customer-avatar.jpg') }}" alt="{{ __('Foto profil pelanggan') }}"></span>
                <div><h1>{{ $user->name }}</h1><p>{{ $user->email }}</p><span class="member-badge"><span class="material-symbols-outlined" aria-hidden="true">verified</span>{{ __('Akun Pelanggan') }}</span></div>
            </div>
            <nav class="profile-nav" aria-label="{{ __('Navigasi profil') }}">
                <a class="is-active" href="#data-diri"><span class="material-symbols-outlined" aria-hidden="true">person</span>{{ __('Data Diri & Preferensi') }}</a>
                <a href="#pesanan"><span class="material-symbols-outlined" aria-hidden="true">receipt_long</span>{{ __('Daftar Transaksi') }}</a>
                <a href="{{ route('products.index') }}"><span class="material-symbols-outlined" aria-hidden="true">restaurant_menu</span>{{ __('Menu Pilihan') }}</a>
            </nav>
            <div class="profile-sidebar-bottom">
                <span>{{ __(':count pesanan terakhir ditampilkan', ['count' => $orders->count()]) }}</span>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="drawer-logout" type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span>{{ __('Keluar dari Akun') }}</button></form>
            </div>
        </aside>

        <div class="profile-main-column">
            <section id="data-diri" class="profile-card">
                <header class="profile-card-header"><div><p class="eyebrow">{{ __('PROFIL SAYA') }}</p><h2>{{ __('Data Diri & Preferensi') }}</h2><p>{{ __('Informasi ini digunakan untuk konfirmasi pesanan Anda.') }}</p></div><span class="material-symbols-outlined" aria-hidden="true">edit</span></header>
                <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                    @csrf
                    @method('PUT')
                    <label>{{ __('Nama lengkap') }}<input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="120" required></label>
                    <label>{{ __('Nomor WhatsApp') }}<input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" required></label>
                    <label>{{ __('Email terhubung') }}<input type="email" value="{{ $user->email }}" readonly></label>
                    <label>{{ __('Preferensi takaran gula') }}<select name="sugar_preference"><option value="normal" @selected(old('sugar_preference', $user->sugar_preference) === 'normal')>{{ __('Normal (100%)') }}</option><option value="less" @selected(old('sugar_preference', $user->sugar_preference) === 'less')>{{ __('Less Sugar (50%)') }}</option></select></label>
                    <div class="profile-form-actions"><button class="button button-primary" type="submit">{{ __('Simpan Perubahan') }}</button></div>
                </form>
            </section>

            <section class="profile-card profile-stats">
                <header class="profile-card-header"><div><p class="eyebrow">{{ __('AKUN ANDA') }}</p><h2>{{ __('Ringkasan Aktivitas') }}</h2><p>{{ __('Informasi akun dan aktivitas pesanan terbaru.') }}</p></div></header>
                <div class="profile-stat-grid">
                    <article><span>{{ __('Transaksi') }}</span><strong>{{ $user->orders()->count() }}</strong><small>{{ __('Total pesanan dibuat') }}</small></article>
                    <article><span>{{ __('Nomor WhatsApp') }}</span><strong class="stat-text">{{ $user->phone ?: __('Belum diisi') }}</strong><small>{{ __('Untuk informasi pesanan') }}</small></article>
                    <article><span>{{ __('Preferensi Gula') }}</span><strong class="stat-text">{{ $user->sugar_preference === 'less' ? __('Gula lebih sedikit') : __('Normal') }}</strong><small>{{ __('Dapat diubah kapan saja') }}</small></article>
                </div>
            </section>

            <section id="pesanan" class="profile-card">
                <header class="profile-card-header"><div><p class="eyebrow">{{ __('PEMBELIAN') }}</p><h2>{{ __('Riwayat Pesanan Terakhir') }}</h2><p>{{ __('Lihat status dan kode pengambilan pesanan Anda.') }}</p></div><a class="text-action" href="{{ route('orders.index') }}">{{ __('Semua Pesanan') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a></header>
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

            <section class="profile-card outlet-profile-card">
                <div><p class="eyebrow">{{ __('OUTLET FAVORIT') }}</p><h2>Lapis &amp; Seduh — Senopati</h2><p>Jl. Senopati No. 42, Jakarta Selatan</p></div>
                <span class="material-symbols-outlined" aria-hidden="true">storefront</span>
            </section>
        </div>
    </div>
@endsection
