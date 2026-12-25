@extends('layouts.app')

@section('title', $product->name)

@section('content')
    @php
        $isCrepe = $product->name === 'Matcha Mille Crepe';
        $gallery = $isCrepe
            ? [
                ['src' => asset('images/design/matcha-mille-crepe.jpg'), 'alt' => 'Matcha Mille Crepe utuh di atas piring keramik'],
                ['src' => asset('images/design/matcha-mille-crepe-side.jpg'), 'alt' => 'Tampak samping lapisan tipis Matcha Mille Crepe'],
                ['src' => asset('images/design/matcha-mille-crepe-top.jpg'), 'alt' => 'Tampak atas Matcha Mille Crepe bertabur matcha'],
                ['src' => asset('images/design/matcha-mille-crepe-slice.jpg'), 'alt' => 'Potongan Matcha Mille Crepe dengan lapisan krim'],
            ]
            : [['src' => $product->imageSource(), 'alt' => $product->name]];
    @endphp

    <div class="page-container product-detail-page">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span>
            <a href="{{ route('products.index') }}">Menu</a><span aria-hidden="true">/</span>
            <span aria-current="page">{{ $product->name }}</span>
        </nav>

        <div class="product-detail-grid">
            <section class="product-gallery" aria-label="Galeri {{ $product->name }}">
                <div class="product-main-image-wrap">
                    <img src="{{ $gallery[0]['src'] }}" alt="{{ $gallery[0]['alt'] }}" class="product-main-image" data-product-gallery-main>
                    <span class="product-gallery-badge"><span class="material-symbols-outlined" aria-hidden="true">eco</span>Signature</span>
                </div>
                @if (count($gallery) > 1)
                    <div class="product-gallery-thumbnails" aria-label="Pilih foto produk">
                        @foreach ($gallery as $index => $image)
                            <button type="button" class="gallery-thumbnail {{ $index === 0 ? 'is-selected' : '' }}" data-gallery-image="{{ $image['src'] }}" data-gallery-alt="{{ $image['alt'] }}" aria-label="Tampilkan foto {{ $index + 1 }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                                <img src="{{ $image['src'] }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="product-detail-info">
                <span class="product-category-label">{{ $product->category === 'dessert' ? 'Dessert' : 'Minuman' }}</span>
                <h1>{{ $product->name }}</h1>
                <p class="product-detail-description">{{ $product->description }}</p>
                <p class="product-detail-price">Rp {{ number_format($product->price, 0, ',', '.') }} <span>/ porsi</span></p>

                <div class="product-detail-highlights">
                    @if ($isCrepe)
                        <article><span class="material-symbols-outlined" aria-hidden="true">layers</span><strong>20+ lapis tipis</strong><span>Tekstur lembut di tiap gigitan</span></article>
                        <article><span class="material-symbols-outlined" aria-hidden="true">spa</span><strong>Matcha Uji autentik</strong><span>Rasa umami khas Kyoto</span></article>
                        <article><span class="material-symbols-outlined" aria-hidden="true">bakery_dining</span><strong>Dibuat setiap hari</strong><span>Fresh dari dapur kami</span></article>
                    @else
                        <article><span class="material-symbols-outlined" aria-hidden="true">eco</span><strong>Bahan pilihan</strong><span>Diracik oleh barista kami</span></article>
                        <article><span class="material-symbols-outlined" aria-hidden="true">schedule</span><strong>Dibuat saat dipesan</strong><span>Untuk kualitas terbaik</span></article>
                        <article><span class="material-symbols-outlined" aria-hidden="true">storefront</span><strong>Ambil di outlet</strong><span>Senopati, Jakarta</span></article>
                    @endif
                </div>

                <div class="product-order-box">
                    @auth
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="product-order-form" data-product-order data-unit-price="{{ (int) round((float) $product->price) }}">
                            @csrf
                            <label for="product-quantity">Jumlah</label>
                            <div class="product-order-controls">
                                <div class="quantity-stepper" aria-label="Jumlah produk">
                                    <button type="button" aria-label="Kurangi jumlah" data-quantity-step="-1">−</button>
                                    <input id="product-quantity" type="number" name="quantity" value="1" min="1" max="20" inputmode="numeric" data-quantity-input>
                                    <button type="button" aria-label="Tambah jumlah" data-quantity-step="1">+</button>
                                </div>
                                <button type="submit" class="button button-primary product-add-button">
                                    <span class="material-symbols-outlined" aria-hidden="true">add_shopping_cart</span>
                                    <span>Tambah ke Keranjang · <span data-order-total>Rp {{ number_format($product->price, 0, ',', '.') }}</span></span>
                                </button>
                            </div>
                        </form>
                    @else
                        <p>Masuk ke akun pelanggan untuk memesan dan melacak status pesanan.</p>
                        <a class="button button-primary button-wide" href="{{ route('login') }}">Masuk untuk Memesan</a>
                    @endauth
                </div>
                <a class="back-to-menu" href="{{ route('products.index') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Kembali ke menu</a>
            </section>
        </div>

        @if ($isCrepe)
            <section class="product-story">
                <div>
                    <span class="section-eyebrow">Dibuat dengan kesabaran</span>
                    <h2>Lapisan demi lapisan, dibuat segar setiap hari.</h2>
                    <p>Crepe tipis ditumpuk dengan krim lembut dan matcha Uji, menghadirkan rasa yang seimbang dari gigitan pertama hingga terakhir.</p>
                </div>
                <img src="{{ asset('images/design/matcha-mille-crepe-slice.jpg') }}" alt="Potongan dekat Matcha Mille Crepe memperlihatkan lapisan crepe dan krim" loading="lazy">
            </section>
        @endif

        @if ($relatedProducts->isNotEmpty())
            <section class="related-products">
                <div class="section-heading">
                    <div><span class="section-eyebrow">Temani pesanan Anda</span><h2>Menu lainnya</h2></div>
                    <a href="{{ route('products.index') }}">Lihat semua menu <span aria-hidden="true">→</span></a>
                </div>
                <div class="product-grid">
                    @foreach ($relatedProducts as $relatedProduct)
                        @include('partials.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
