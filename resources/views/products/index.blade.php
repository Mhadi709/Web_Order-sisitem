@extends('layouts.app')

@section('title', __('Menu & Pembayaran'))

@section('content')
    <div class="menu-page-content">
        <section class="outlet-strip" aria-label="{{ __('Informasi outlet dan jam buka') }}">
            <button type="button" class="outlet-item" data-outlet-open aria-haspopup="dialog"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">location_on</span><span class="outlet-item-copy"><strong>{{ __('Outlet Senopati, Jakarta Selatan') }}</strong><span>Jl. Senopati No. 42 · {{ __('Ambil di kasir') }}</span></span><span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span></button>
            <button type="button" class="outlet-item" data-outlet-open aria-haspopup="dialog"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">schedule</span><span class="outlet-item-copy"><strong>{{ __('Buka Setiap Hari, 08:00–22:00 WIB') }}</strong><span>{{ __('Estimasi penyiapan 5–10 menit') }}</span></span><span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span></button>
            <button type="button" class="outlet-item" data-outlet-open aria-haspopup="dialog"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">qr_code_2</span><span class="outlet-item-copy"><strong>{{ __('Ambil Pakai Kode') }}</strong><span>{{ __('Tanpa antre di kasir') }}</span></span><span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span></button>
        </section>

        <div class="menu-layout">
            <section class="catalog-column">
                <header class="section-header catalog-header">
                    <div><p class="eyebrow">{{ __('MENU HARI INI') }}</p><h1>{{ __('Menu Minuman & Dessert') }}</h1><p>{{ __('Pilih racikan minuman artisan dan dessert segar untuk diambil langsung di outlet.') }}</p></div>
                </header>
                <div class="category-pills" role="group" aria-label="{{ __('Filter kategori menu') }}">
                    <button type="button" class="category-pill is-active" data-category-filter="semua">{{ __('Semua Menu') }} ({{ $products->total() }})</button>
                    <button type="button" class="category-pill" data-category-filter="minuman">{{ __('Minuman Signature') }} ({{ $categoryCounts->get('minuman', 0) }})</button>
                    <button type="button" class="category-pill" data-category-filter="dessert">{{ __('Dessert & Tart') }} ({{ $categoryCounts->get('dessert', 0) }})</button>
                </div>
                <div class="menu-grid" data-menu-grid>
                    @forelse ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @empty
                        <div class="empty-state"><h2>{{ __('Menu sedang disiapkan') }}</h2><p>{{ __('Belum ada produk tersedia saat ini.') }}</p></div>
                    @endforelse
                </div>
            </section>

            <aside id="keranjang-bayar" class="cart-summary-card">
                <header class="cart-summary-heading">
                    <div><p class="eyebrow">{{ __('PESANANMU') }}</p><h2>{{ __('Keranjang') }} <span>({{ $cartCount }})</span></h2></div>
                    <span class="cart-summary-icon material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                </header>
                @if ($cartItems === [])
                    <div class="cart-empty">
                        <span class="material-symbols-outlined" aria-hidden="true">shopping_basket</span>
                        <p>{{ __('Keranjangmu masih kosong.') }}<br>{{ __('Pilih menu favorit untuk memulai.') }}</p>
                    </div>
                @else
                    <div class="cart-summary-items">
                        @foreach ($cartItems as $item)
                            <div class="cart-summary-line"><span>{{ $item['quantity'] }}× {{ $item['product']->name }}</span><strong>{{ 'Rp '.number_format($item['line_total'], 0, ',', '.') }}</strong></div>
                        @endforeach
                    </div>
                    <div class="summary-total"><span>Subtotal</span><strong>{{ 'Rp '.number_format($cartTotal, 0, ',', '.') }}</strong></div>
                    <a class="text-action small-action" href="{{ route('cart.show') }}">{{ __('Ubah isi keranjang') }}</a>
                    <p class="cart-note">{{ __('Pembayaran demo hanya simulasi. Pesanan diambil di Outlet Senopati.') }}</p>
                    <a class="button button-primary button-wide" href="{{ route('checkout.show') }}">{{ __('Lanjut ke Pembayaran') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                @endif
                <a class="button button-outline button-wide cart-view-button" href="{{ route('cart.show') }}">{{ __('Lihat Keranjang') }}</a>
            </aside>
        </div>
    </div>
@endsection
