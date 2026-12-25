@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="home-content">
        <section id="sorotan-utama" class="hero-carousel" aria-label="Sorotan utama Lapis & Seduh">
            <div class="hero-track" data-hero-track>
                <article class="hero-slide">
                    <img src="{{ asset('images/design/hero-artisan-table.jpg') }}" alt="Matcha, minuman cokelat, dan Basque burnt cheesecake di meja linen" fetchpriority="high">
                    <div class="hero-shade"></div>
                    <div class="hero-copy">
                        <span class="design-badge">
                            <span class="material-symbols-outlined" aria-hidden="true">{{ auth()->check() ? 'verified' : 'eco' }}</span>
                            @auth
                                Halo, {{ auth()->user()->name }}
                            @else
                                Kedai Minuman &amp; Dessert Artisan
                            @endauth
                        </span>
                        <h1>
                            @auth
                                Pesan Racikan Favoritmu Tanpa Antre
                            @else
                                Seduhan Matcha &amp; Kue Panggang Segar Setiap Hari
                            @endauth
                        </h1>
                        <p>
                            @auth
                                Nikmati kemudahan memesan langsung dari menu. Bayar secara simulasi, lalu ambil di kasir menggunakan kode pengambilan.
                            @else
                                Jelajahi menu racikan khas Kyoto dan dessert pilihan kami. Masuk atau daftar untuk memesan online dan ambil langsung di outlet.
                            @endauth
                        </p>
                        <div class="hero-actions">
                            @auth
                                <a class="button button-primary-container" href="{{ route('products.index') }}">Pesan Sekarang <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                                @if ($latestOrder)
                                    <a class="button button-glass" href="{{ route('orders.show', $latestOrder) }}">Lacak Pesanan #{{ $latestOrder->id }}</a>
                                @endif
                            @else
                                <a class="button button-primary-container" href="{{ route('login') }}">Masuk / Daftar untuk Memesan <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                                <a class="button button-glass" href="#katalog-menu">Lihat Menu di Bawah</a>
                            @endauth
                        </div>
                    </div>
                </article>
                <article class="hero-slide">
                    <img src="{{ asset('images/design/iced-uji-matcha-latte.jpg') }}" alt="Iced Uji Matcha Latte" loading="lazy">
                    <div class="hero-shade"></div>
                    <div class="hero-copy">
                        <span class="design-badge">Minuman Signature</span>
                        <h2>Iced Uji Matcha Latte Kyoto</h2>
                        <p>Matcha seremonial pilihan dengan susu oat dingin dan buih lembut tanpa pemanis berlebih.</p>
                        <a class="button button-primary-container" href="{{ auth()->check() ? route('products.index') : route('login') }}">
                            @auth Pesan Ulang @else Masuk untuk Memesan @endauth · Rp 42.000
                        </a>
                    </div>
                </article>
                <article class="hero-slide">
                    <img src="{{ asset('images/design/basque-burnt-cheesecake.jpg') }}" alt="Basque Burnt Cheesecake" loading="lazy">
                    <div class="hero-shade"></div>
                    <div class="hero-copy">
                        <span class="design-badge badge-dessert">Dipanggang Segar Tiap Pagi</span>
                        <h2>Basque Burnt Cheesecake Lumer</h2>
                        <p>Kue keju panggang karamel dengan bagian tengah lembut dan sajian buah beri segar.</p>
                        <a class="button button-primary-container" href="{{ auth()->check() ? route('products.index') : route('login') }}">
                            @auth Tambah ke Pesanan @else Masuk untuk Memesan @endauth · Rp 52.000
                        </a>
                    </div>
                </article>
            </div>
            <button type="button" class="hero-arrow hero-prev" aria-label="Slide sebelumnya" data-hero-prev><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>
            <button type="button" class="hero-arrow hero-next" aria-label="Slide berikutnya" data-hero-next><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>
            <div class="hero-dots" role="group" aria-label="Pilih slide">
                @for ($slide = 0; $slide < 3; $slide++)
                    <button type="button" aria-label="Slide {{ $slide + 1 }}" data-hero-dot="{{ $slide }}" class="{{ $slide === 0 ? 'is-active' : '' }}"></button>
                @endfor
            </div>
        </section>

        <section id="lokasi-outlet" class="outlet-strip" aria-label="Informasi outlet dan jam buka">
            <div class="outlet-item">
                <span class="outlet-icon material-symbols-outlined" aria-hidden="true">location_on</span>
                <div><strong>Outlet Senopati, Jakarta Selatan</strong><span>Jl. Senopati No. 42 · Ambil di kasir</span></div>
                <span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span>
            </div>
            <div class="outlet-item">
                <span class="outlet-icon material-symbols-outlined" aria-hidden="true">schedule</span>
                <div><strong>Buka Setiap Hari, 08:00–22:00 WIB</strong><span>Estimasi penyiapan 5–10 menit</span></div>
                <span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span>
            </div>
            <div class="outlet-item">
                <span class="outlet-icon material-symbols-outlined" aria-hidden="true">qr_code_2</span>
                <div><strong>Ambil Pakai Kode</strong><span>Tanpa antre di kasir</span></div>
                <span class="material-symbols-outlined outlet-info-icon" aria-hidden="true">info</span>
            </div>
        </section>

        @if ($latestOrder && in_array($latestOrder->status, ['pending_payment', 'processing', 'ready'], true))
            <a class="active-order-banner" href="{{ route('orders.show', $latestOrder) }}">
                <span class="material-symbols-outlined" aria-hidden="true">receipt_long</span>
                <span><strong>Pesanan #{{ $latestOrder->id }}</strong><small>{{ $latestOrder->status === 'pending_payment' ? 'Menunggu pembayaran' : ($latestOrder->status === 'ready' ? 'Siap diambil di kasir' : 'Sedang disiapkan') }}</small></span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </a>
        @endif

        <section id="katalog-menu" class="home-menu-section">
            <header class="section-header home-menu-heading">
                <div><p class="eyebrow">RACIKAN PILIHAN</p><h2>Menu Pilihan Hari Ini</h2><p>Pilih minuman artisan dan dessert segar yang dibuat setiap hari.</p></div>
                <div class="category-pills" role="group" aria-label="Filter menu beranda">
                    <button type="button" class="category-pill is-active" data-category-filter="semua">Semua ({{ $products->count() }})</button>
                    <button type="button" class="category-pill" data-category-filter="minuman">Minuman ({{ $products->where('category', 'minuman')->count() }})</button>
                    <button type="button" class="category-pill" data-category-filter="dessert">Dessert ({{ $products->where('category', 'dessert')->count() }})</button>
                </div>
            </header>
            <div class="menu-showcase-grid">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'compact' => true])
                @empty
                    <div class="empty-state"><h2>Menu sedang disiapkan</h2><p>Silakan kembali lagi nanti.</p></div>
                @endforelse
            </div>
            <a class="text-action home-all-menu" href="{{ route('products.index') }}">Lihat Semua Menu <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
        </section>

        @guest
            <section class="guest-invitation">
                <div><h2>Siap Memesan Tanpa Antre?</h2><p>Masuk atau daftar untuk mulai memesan, membayar, dan menerima kode pengambilan kasir.</p></div>
                <a class="button button-primary" href="{{ route('register') }}">Masuk atau Daftar Gratis <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
            </section>
        @endguest
    </div>
@endsection
