@extends('layouts.app')

@section('title', __('Beranda'))

@section('content')
    <div class="home-content">
        <section id="sorotan-utama" class="hero-carousel" aria-label="{{ __('Sorotan utama Lapis & Seduh') }}">
            <div class="hero-track" data-hero-track>
                <article class="hero-slide">
                    <img src="{{ asset('images/design/hero-artisan-table.jpg') }}" alt="Matcha, minuman cokelat, dan Basque burnt cheesecake di meja linen" fetchpriority="high">
                    <div class="hero-shade"></div>
                    <div class="hero-copy">
                        <span class="design-badge">
                            <span class="material-symbols-outlined" aria-hidden="true">{{ auth()->check() ? 'verified' : 'eco' }}</span>
                            @auth
                                {{ __('Halo, :name', ['name' => auth()->user()->name]) }}
                            @else
                                {{ __('Kedai Minuman & Dessert Artisan') }}
                            @endauth
                        </span>
                        <h1>
                            @auth
                                {{ __('Pesan Racikan Favoritmu Tanpa Antre') }}
                            @else
                                {{ __('Seduhan Matcha & Kue Panggang Segar Setiap Hari') }}
                            @endauth
                        </h1>
                        <p>
                            @auth
                                {{ __('Nikmati kemudahan memesan langsung dari menu. Bayar secara simulasi, lalu ambil di kasir menggunakan kode pengambilan.') }}
                            @else
                                {{ __('Jelajahi menu racikan khas Kyoto dan dessert pilihan kami. Masuk atau daftar untuk memesan online dan ambil langsung di outlet.') }}
                            @endauth
                        </p>
                        <div class="hero-actions">
                            @auth
                                <a class="button button-primary-container" href="{{ route('products.index') }}">{{ __('Pesan Sekarang') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                                @if ($latestOrder)
                                    <a class="button button-glass" href="{{ route('orders.show', $latestOrder) }}">{{ __('Lacak Pesanan') }} #{{ $latestOrder->id }}</a>
                                @endif
                            @else
                                <a class="button button-primary-container" href="{{ route('login') }}">{{ __('Masuk / Daftar untuk Memesan') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                                <a class="button button-glass" href="#katalog-menu">{{ __('Lihat Menu di Bawah') }}</a>
                            @endauth
                        </div>
                    </div>
                </article>
                <article class="hero-slide">
                    <img src="{{ asset('images/design/iced-uji-matcha-latte.jpg') }}" alt="Iced Uji Matcha Latte" loading="lazy">
                    <div class="hero-shade"></div>
                    <div class="hero-copy">
                        <span class="design-badge">{{ __('Minuman Signature') }}</span>
                        <h2>{{ __('Iced Uji Matcha Latte Kyoto') }}</h2>
                        <p>{{ __('Matcha seremonial pilihan dengan susu oat dingin dan buih lembut tanpa pemanis berlebih.') }}</p>
                        <a class="button button-primary-container" href="{{ auth()->check() ? route('products.index') : route('login') }}">
                            @auth {{ __('Pesan Ulang') }} @else {{ __('Masuk untuk Memesan') }} @endauth · Rp 42.000
                        </a>
                    </div>
                </article>
                <article class="hero-slide">
                    <img src="{{ asset('images/design/basque-burnt-cheesecake.jpg') }}" alt="Basque Burnt Cheesecake" loading="lazy">
                    <div class="hero-shade"></div>
                    <div class="hero-copy">
                        <span class="design-badge badge-dessert">{{ __('Dipanggang Segar Tiap Pagi') }}</span>
                        <h2>{{ __('Basque Burnt Cheesecake Lumer') }}</h2>
                        <p>{{ __('Kue keju panggang karamel dengan bagian tengah lembut dan sajian buah beri segar.') }}</p>
                        <a class="button button-primary-container" href="{{ auth()->check() ? route('products.index') : route('login') }}">
                            @auth {{ __('Tambah ke Pesanan') }} @else {{ __('Masuk untuk Memesan') }} @endauth · Rp 52.000
                        </a>
                    </div>
                </article>
            </div>
            <button type="button" class="hero-arrow hero-prev" aria-label="{{ __('Slide sebelumnya') }}" data-hero-prev><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>
            <button type="button" class="hero-arrow hero-next" aria-label="{{ __('Slide berikutnya') }}" data-hero-next><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>
            <div class="hero-dots" role="group" aria-label="{{ __('Pilih slide') }}">
                @for ($slide = 0; $slide < 3; $slide++)
                    <button type="button" aria-label="Slide {{ $slide + 1 }}" data-hero-dot="{{ $slide }}" class="{{ $slide === 0 ? 'is-active' : '' }}"></button>
                @endfor
            </div>
        </section>

        <section id="lokasi-outlet" class="outlet-strip" aria-label="{{ __('Informasi outlet dan jam buka') }}">
            <button type="button" class="outlet-item" data-outlet-open aria-haspopup="dialog">
                <span class="outlet-icon material-symbols-outlined" aria-hidden="true">location_on</span>
                <span class="outlet-item-copy"><strong>{{ __('Outlet Senopati, Jakarta Selatan') }}</strong><span>Jl. Senopati No. 42 · {{ __('Ambil di kasir') }}</span></span>
                <span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span>
            </button>
            <button type="button" class="outlet-item" data-outlet-open aria-haspopup="dialog">
                <span class="outlet-icon material-symbols-outlined" aria-hidden="true">schedule</span>
                <span class="outlet-item-copy"><strong>{{ __('Buka Setiap Hari, 08:00–22:00 WIB') }}</strong><span>{{ __('Estimasi penyiapan 5–10 menit') }}</span></span>
                <span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span>
            </button>
            <button type="button" class="outlet-item" data-outlet-open aria-haspopup="dialog">
                <span class="outlet-icon material-symbols-outlined" aria-hidden="true">qr_code_2</span>
                <span class="outlet-item-copy"><strong>{{ __('Ambil Pakai Kode') }}</strong><span>{{ __('Tanpa antre di kasir') }}</span></span>
                <span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span>
            </button>
        </section>

        @if ($latestOrder && in_array($latestOrder->status, ['pending_payment', 'processing', 'ready'], true))
            <a class="active-order-banner" href="{{ route('orders.show', $latestOrder) }}">
                <span class="material-symbols-outlined" aria-hidden="true">receipt_long</span>
                <span><strong>{{ __('Pesanan') }} #{{ $latestOrder->id }}</strong><small>{{ $latestOrder->status === 'pending_payment' ? __('Menunggu pembayaran') : ($latestOrder->status === 'ready' ? __('Siap diambil di kasir') : __('Sedang disiapkan')) }}</small></span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </a>
        @endif

        <section id="katalog-menu" class="home-menu-section">
            <header class="section-header home-menu-heading">
                <div><p class="eyebrow">{{ __('RACIKAN PILIHAN') }}</p><h2>{{ __('Menu Pilihan Hari Ini') }}</h2><p>{{ __('Pilih minuman artisan dan dessert segar yang dibuat setiap hari.') }}</p></div>
                <div class="category-pills" role="group" aria-label="{{ __('Filter menu beranda') }}">
                    <button type="button" class="category-pill is-active" data-category-filter="semua">{{ __('Semua') }} ({{ $products->count() }})</button>
                    <button type="button" class="category-pill" data-category-filter="minuman">{{ __('Minuman') }} ({{ $products->where('category', 'minuman')->count() }})</button>
                    <button type="button" class="category-pill" data-category-filter="dessert">{{ __('Dessert') }} ({{ $products->where('category', 'dessert')->count() }})</button>
                </div>
            </header>
            <div class="menu-showcase-grid">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'compact' => true])
                @empty
                    <div class="empty-state"><h2>{{ __('Menu sedang disiapkan') }}</h2><p>{{ __('Silakan kembali lagi nanti.') }}</p></div>
                @endforelse
            </div>
            <a class="text-action home-all-menu" href="{{ route('products.index') }}">{{ __('Lihat Semua Menu') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
        </section>

        @guest
            <section class="guest-invitation">
                <div><h2>{{ __('Siap Memesan Tanpa Antre?') }}</h2><p>{{ __('Masuk atau daftar untuk mulai memesan, membayar, dan menerima kode pengambilan kasir.') }}</p></div>
                <a class="button button-primary" href="{{ route('register') }}">{{ __('Masuk atau Daftar Gratis') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
            </section>
        @endguest
    </div>
@endsection
