@extends('layouts.app')

@section('title', $product->name)

@section('content')
    @php
        $isCrepe = $product->name === 'Matcha Mille Crepe';
        $gallery = $isCrepe
            ? [
                ['src' => asset('images/design/matcha-mille-crepe.jpg'), 'alt' => 'Matcha Mille Crepe utuh di atas piring keramik', 'caption' => 'Tampak depan'],
                ['src' => asset('images/design/matcha-mille-crepe-side.jpg'), 'alt' => 'Tampak samping lapisan tipis Matcha Mille Crepe', 'caption' => 'Tampak samping'],
                ['src' => asset('images/design/matcha-mille-crepe-top.jpg'), 'alt' => 'Tampak atas Matcha Mille Crepe bertabur matcha', 'caption' => 'Tampak atas'],
                ['src' => asset('images/design/matcha-mille-crepe-slice.jpg'), 'alt' => 'Potongan Matcha Mille Crepe dengan lapisan krim', 'caption' => 'Potongan'],
            ]
            : [['src' => $product->imageSource(), 'alt' => $product->name, 'caption' => 'Tampak depan']];
        $variants = $product->variants;
        $selectedVariant = $variants->first();
        $initialPrice = (float) ($selectedVariant?->price ?? $product->price);
        $initialStock = min($product->stock, $selectedVariant?->stock ?? $product->stock);
    @endphp

    <div class="page-container product-detail-page">
        <nav class="breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('home') }}">{{ __('Kembali ke Beranda') }}</a><span aria-hidden="true">/</span>
            <a href="{{ route('products.index') }}">{{ __('Menu') }}</a><span aria-hidden="true">/</span>
            <span aria-current="page">{{ $product->name }}</span>
        </nav>

        <div class="product-detail-grid">
            <section class="product-gallery" aria-label="{{ __('Galeri') }} {{ $product->name }}">
                <div class="product-main-image-wrap">
                    @if ($gallery[0]['src'])
                        <img src="{{ $gallery[0]['src'] }}" alt="{{ $gallery[0]['alt'] }}" class="product-main-image" data-product-gallery-main>
                    @endif
                    <span class="product-gallery-badge"><span class="material-symbols-outlined" aria-hidden="true">eco</span>{{ __('Dessert Pilihan') }}</span>
                    @if (count($gallery) > 1)
                        <button class="gallery-arrow gallery-prev" type="button" aria-label="{{ __('Foto sebelumnya') }}" data-gallery-prev><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>
                        <button class="gallery-arrow gallery-next" type="button" aria-label="{{ __('Foto berikutnya') }}" data-gallery-next><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>
                        <span class="gallery-counter"><span data-gallery-current>1</span> / {{ count($gallery) }} · <span data-gallery-caption>{{ __($gallery[0]['caption']) }}</span></span>
                    @endif
                </div>
                @if (count($gallery) > 1)
                    <div class="product-gallery-thumbnails" aria-label="{{ __('Pilih foto produk') }}">
                        @foreach ($gallery as $index => $image)
                            <button type="button" class="gallery-thumbnail {{ $index === 0 ? 'is-selected' : '' }}" data-gallery-image="{{ $image['src'] }}" data-gallery-alt="{{ $image['alt'] }}" data-gallery-caption="{{ __($image['caption']) }}" aria-label="{{ __('Tampilkan foto') }} {{ $index + 1 }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                                <img src="{{ $image['src'] }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="product-detail-highlights">
                    @if ($isCrepe)
                        <article><span class="material-symbols-outlined" aria-hidden="true">layers</span><strong>{{ __('20 Lapisan Krep') }}</strong><span>{{ __('Krep tipis buatan segar') }}</span></article>
                        <article><span class="material-symbols-outlined" aria-hidden="true">spa</span><strong>{{ __('Matcha Uji Asli') }}</strong><span>{{ __('Grade seremonial Jepang') }}</span></article>
                        <article><span class="material-symbols-outlined" aria-hidden="true">schedule</span><strong>{{ __('5–10 Menit') }}</strong><span>{{ __('Siap diambil di kasir') }}</span></article>
                    @else
                        <article><span class="material-symbols-outlined" aria-hidden="true">eco</span><strong>{{ __('Bahan pilihan') }}</strong><span>{{ __('Diracik oleh barista kami') }}</span></article>
                        <article><span class="material-symbols-outlined" aria-hidden="true">schedule</span><strong>{{ __('Dibuat saat dipesan') }}</strong><span>{{ __('Untuk kualitas terbaik') }}</span></article>
                        <article><span class="material-symbols-outlined" aria-hidden="true">storefront</span><strong>{{ __('Ambil di outlet') }}</strong><span>{{ __('Senopati, Jakarta') }}</span></article>
                    @endif
                </div>
            </section>

            <section class="product-detail-info">
                <div class="product-detail-meta">
                    <span class="product-category-label">{{ $product->category === 'dessert' ? __('Dessert') : __('Minuman') }}</span>
                    <button class="product-review-link" type="button" data-review-open aria-haspopup="dialog" aria-controls="product-reviews">
                        <span class="material-symbols-outlined" aria-hidden="true">star</span>{{ __('Ulasan pelanggan') }}
                    </button>
                </div>
                <h1>{{ $product->name }}</h1>
                <p class="product-detail-description">{{ $product->description }}</p>
                <p class="product-detail-price" data-product-price>Rp <span data-price-value>{{ number_format($initialPrice, 0, ',', '.') }}</span> <span>/ {{ __('porsi') }}</span></p>

                <div class="product-order-box">
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="product-order-form" data-product-order data-unit-price="{{ (int) round($initialPrice) }}" data-max-quantity="{{ $initialStock }}">
                        @csrf
                        @if ($variants->isNotEmpty())
                            <fieldset class="product-option-group">
                                <legend>{{ __('Pilih Ukuran Porsi') }}</legend>
                                <div class="variant-options">
                                    @foreach ($variants as $index => $variant)
                                        <button type="button" class="variant-option {{ $index === 0 ? 'is-selected' : '' }}" data-variant-option data-variant-id="{{ $variant->id }}" data-variant-price="{{ (int) round((float) $variant->price) }}" data-variant-stock="{{ $variant->stock }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                                            <strong>{{ $variant->name }}</strong>
                                            <span>Rp {{ number_format((float) $variant->price, 0, ',', '.') }}</span>
                                        </button>
                                    @endforeach
                                </div>
                                <input type="hidden" name="variant_id" value="{{ $selectedVariant?->id }}" data-selected-variant>
                            </fieldset>
                        @endif

                        <fieldset class="product-option-group">
                            <legend>{{ __('Tingkat Kemanisan (Takaran Matcha)') }}</legend>
                            <div class="sugar-options">
                                <button type="button" class="sugar-option is-selected" data-sugar-option data-sugar-level="normal" aria-pressed="true">{{ __('Normal (100%)') }}</button>
                                <button type="button" class="sugar-option" data-sugar-option data-sugar-level="less" aria-pressed="false">{{ __('Less Sugar (50%)') }}</button>
                                <button type="button" class="sugar-option" data-sugar-option data-sugar-level="none" aria-pressed="false">{{ __('Tanpa Gula') }}</button>
                            </div>
                            <input type="hidden" name="sugar_level" value="normal" data-selected-sugar>
                        </fieldset>

                        <label class="product-note-field" for="order-note">
                            <span>{{ __('Catatan untuk Kasir / Dapur (opsional)') }}</span>
                            <input id="order-note" type="text" name="order_note" maxlength="500" placeholder="{{ __('Contoh: Pisahkan bubuk matcha atau tambahkan lilin kecil') }}">
                        </label>

                        <div class="product-order-controls">
                            <div class="quantity-stepper" aria-label="{{ __('Jumlah produk') }}">
                                <button type="button" aria-label="{{ __('Kurangi jumlah') }}" data-quantity-step="-1">−</button>
                                <input id="product-quantity" type="number" name="quantity" value="1" min="1" max="{{ min(20, $initialStock) }}" inputmode="numeric" data-quantity-input>
                                <button type="button" aria-label="{{ __('Tambah jumlah') }}" data-quantity-step="1">+</button>
                            </div>
                            @auth
                                <button type="submit" class="button button-primary product-add-button">
                                    <span class="material-symbols-outlined" aria-hidden="true">add_shopping_cart</span>
                                    <span>{{ __('Tambah ke Keranjang') }} — <span data-order-total>Rp {{ number_format($initialPrice, 0, ',', '.') }}</span></span>
                                </button>
                            @else
                                <a class="button button-primary product-add-button" href="{{ route('login') }}">{{ __('Masuk untuk Memesan') }}</a>
                            @endauth
                        </div>
                    </form>
                </div>
                <a class="back-to-menu" href="{{ route('products.index') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>{{ __('Kembali ke menu') }}</a>
            </section>
        </div>

        <section class="product-composition" aria-label="{{ __('Informasi bahan dan penyajian') }}">
            <article>
                <h2>{{ __('Bahan Utama') }}</h2>
                <p>{{ $isCrepe ? __('Tepung terigu Jepang, telur organik, susu segar, krim kocok ringan, dan bubuk Uji Matcha pilihan.') : __('Informasi bahan lengkap tersedia di outlet.') }}</p>
            </article>
            <article>
                <h2>{{ __('Info Alergen') }}</h2>
                <p>{{ $isCrepe ? __('Mengandung produk susu, telur, dan gluten gandum. Diproduksi di dapur bebas kacang.') : __('Silakan konfirmasi informasi alergen kepada staf outlet sebelum memesan.') }}</p>
            </article>
            <article>
                <h2>{{ __('Saran Penyajian') }}</h2>
                <p>{{ $isCrepe ? __('Nikmati dalam kondisi dingin (4°C). Sangat cocok dipadukan dengan Iced Uji Matcha Latte atau Hojicha.') : __('Menu dibuat saat dipesan dan paling nikmat dinikmati segera.') }}</p>
            </article>
        </section>

        @if ($relatedProducts->isNotEmpty())
            <section class="related-products">
                <div class="section-heading">
                    <div><span class="section-eyebrow">{{ __('Temani pesanan Anda') }}</span><h2>{{ __('Pasangan Minuman & Dessert Lainnya') }}</h2></div>
                    <a href="{{ route('products.index') }}">{{ __('Lihat Semua Menu') }} <span aria-hidden="true">→</span></a>
                </div>
                <div class="product-grid">
                    @foreach ($relatedProducts as $relatedProduct)
                        @include('partials.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <dialog id="product-reviews" class="site-modal reviews-modal" aria-labelledby="product-reviews-title" data-review-modal>
        <div class="site-modal-heading">
            <div><span class="section-eyebrow">{{ $product->name }}</span><h2 id="product-reviews-title">{{ __('Ulasan Pelanggan') }}</h2></div>
            <button class="icon-button" type="button" aria-label="{{ __('Tutup') }}" data-modal-close><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
        </div>
        <p>{{ __('Ulasan pelanggan belum tersedia di demo ini.') }}</p>
    </dialog>
@endsection
