@extends('layouts.app')

@section('title', 'Menu & Pembayaran')

@section('content')
    <div class="menu-page-content">
        <section class="outlet-strip" aria-label="Informasi outlet dan jam buka">
            <div class="outlet-item"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">location_on</span><div><strong>Outlet Senopati, Jakarta Selatan</strong><span>Jl. Senopati No. 42 · Ambil di kasir</span></div></div>
            <div class="outlet-item"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">schedule</span><div><strong>Buka Setiap Hari, 08:00–22:00 WIB</strong><span>Estimasi penyiapan 5–10 menit</span></div></div>
            <div class="outlet-item"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">qr_code_2</span><div><strong>Ambil Pakai Kode</strong><span>Tanpa antre di kasir</span></div></div>
        </section>

        <div class="menu-layout">
            <section class="catalog-column">
                <header class="section-header catalog-header">
                    <div><p class="eyebrow">MENU HARI INI</p><h1>Menu Minuman &amp; Dessert</h1><p>Pilih racikan minuman artisan dan dessert segar untuk diambil langsung di outlet.</p></div>
                </header>
                <div class="category-pills" role="group" aria-label="Filter kategori menu">
                    <button type="button" class="category-pill is-active" data-category-filter="semua">Semua Menu ({{ $products->total() }})</button>
                    <button type="button" class="category-pill" data-category-filter="minuman">Minuman Signature ({{ $categoryCounts->get('minuman', 0) }})</button>
                    <button type="button" class="category-pill" data-category-filter="dessert">Dessert &amp; Tart ({{ $categoryCounts->get('dessert', 0) }})</button>
                </div>
                <div class="menu-grid" data-menu-grid>
                    @forelse ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @empty
                        <div class="empty-state"><h2>Menu sedang disiapkan</h2><p>Belum ada produk tersedia saat ini.</p></div>
                    @endforelse
                </div>
            </section>

            <aside id="keranjang-bayar" class="cart-summary-card">
                <header class="cart-summary-heading">
                    <div><p class="eyebrow">PESANANMU</p><h2>Keranjang <span>({{ $cartCount }})</span></h2></div>
                    <span class="cart-summary-icon material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                </header>
                @if ($cartItems === [])
                    <div class="cart-empty">
                        <span class="material-symbols-outlined" aria-hidden="true">shopping_basket</span>
                        <p>Keranjangmu masih kosong.<br>Pilih menu favorit untuk memulai.</p>
                    </div>
                @else
                    <div class="cart-summary-items">
                        @foreach ($cartItems as $item)
                            <div class="cart-summary-line"><span>{{ $item['quantity'] }}× {{ $item['product']->name }}</span><strong>{{ 'Rp '.number_format($item['line_total'], 0, ',', '.') }}</strong></div>
                        @endforeach
                    </div>
                    <div class="summary-total"><span>Subtotal</span><strong>{{ 'Rp '.number_format($cartTotal, 0, ',', '.') }}</strong></div>
                    <a class="text-action small-action" href="{{ route('cart.show') }}">Ubah isi keranjang</a>
                    <p class="cart-note">Pembayaran demo bersifat simulasi. Ambil pesanan di Outlet Senopati.</p>
                    <a class="button button-primary button-wide" href="{{ route('checkout.show') }}">Lanjut ke Pembayaran <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                @endif
                <a class="button button-outline button-wide cart-view-button" href="{{ route('cart.show') }}">Lihat Keranjang</a>
            </aside>
        </div>
    </div>
@endsection
