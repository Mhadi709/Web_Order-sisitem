@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="detail-page-content">
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('products.index') }}">Menu</a><span>/</span>{{ $product->name }}</nav>
        <div class="detail-back-row">
            <a class="text-action" href="{{ route('products.index') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Kembali ke Menu</a>
            <span class="outlet-caption">Outlet Senopati · Pengambilan di kasir</span>
        </div>
        <section class="detail-grid">
            <div class="detail-gallery">
                <div class="detail-main-photo">
                    @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" fetchpriority="high" data-fallback-image>
                    @endif
                    <span class="photo-placeholder material-symbols-outlined" aria-hidden="true" data-fallback-placeholder @if ($product->image_url) hidden @endif>{{ $product->category === 'dessert' ? 'cake' : 'local_cafe' }}</span>
                    <span class="photo-tag">{{ $product->category === 'dessert' ? 'Dessert Pilihan' : 'Minuman Signature' }}</span>
                    <span class="photo-counter">Menu Lapis &amp; Seduh</span>
                </div>
                <div class="detail-highlights">
                    <article><span class="material-symbols-outlined" aria-hidden="true">eco</span><strong>Bahan pilihan</strong><small>Diracik segar setiap hari</small></article>
                    <article><span class="material-symbols-outlined" aria-hidden="true">schedule</span><strong>5–10 menit</strong><small>Siap ambil di kasir</small></article>
                    <article><span class="material-symbols-outlined" aria-hidden="true">storefront</span><strong>Outlet Senopati</strong><small>Ambil tanpa antre</small></article>
                </div>
            </div>

            <article class="detail-product-card">
                <header class="detail-product-heading">
                    <div class="detail-status-row">
                        <span class="available-badge"><span class="material-symbols-outlined" aria-hidden="true">check_circle</span>Tersedia Hari Ini</span>
                        <span class="stock-label">{{ $product->stock }} tersedia</span>
                    </div>
                    <p class="eyebrow">{{ $product->category === 'dessert' ? 'DESSERT & TART' : 'MINUMAN SIGNATURE' }}</p>
                    <h1>{{ $product->name }}</h1>
                    <p class="detail-price">{{ 'Rp '.number_format((float) $product->price, 0, ',', '.') }}</p>
                    <p class="detail-description">{{ $product->description }}</p>
                </header>
                <div class="detail-product-facts">
                    <div><span class="material-symbols-outlined" aria-hidden="true">restaurant</span><span>Disiapkan setelah pembayaran dikonfirmasi.</span></div>
                    <div><span class="material-symbols-outlined" aria-hidden="true">location_on</span><span>Ambil di Outlet Senopati, Jakarta Selatan.</span></div>
                </div>
                @if ($product->stock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="detail-add-form">
                        @csrf
                        <label for="quantity">Jumlah</label>
                        <div class="detail-buy-row">
                            <input id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1" required>
                            <button class="button button-primary" type="submit"><span class="material-symbols-outlined" aria-hidden="true">add_shopping_cart</span>Tambah ke Keranjang</button>
                        </div>
                    </form>
                @else
                    <p class="notice">Stok produk sedang habis.</p>
                @endif
            </article>
        </section>

        <section class="recommendations">
            <header class="section-header"><div><p class="eyebrow">COBA JUGA</p><h2>Pasangan Minuman &amp; Dessert Lainnya</h2></div><a class="text-action" href="{{ route('products.index') }}">Lihat Semua Menu <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a></header>
            <div class="recommendation-grid">
                @foreach ($relatedProducts as $related)
                    @include('partials.product-card', ['product' => $related])
                @endforeach
            </div>
        </section>
    </div>
@endsection
