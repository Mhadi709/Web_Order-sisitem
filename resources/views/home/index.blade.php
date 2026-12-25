@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="home-content">
        <section id="sorotan-utama" class="hero-carousel" aria-label="Sorotan utama Lapis & Seduh">
            <div class="hero-track" data-hero-track>
                <article class="hero-slide">
                    <img src="https://images.pexels.com/photos/302899/pexels-photo-302899.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1200" alt="Racikan matcha dan dessert artisan" fetchpriority="high">
                    <div class="hero-shade"></div>
                    <div class="hero-copy">
                        <span class="design-badge"><span class="material-symbols-outlined" aria-hidden="true">eco</span>Kedai Minuman &amp; Dessert Artisan</span>
                        <h1>
                            @auth
                                {{ 'Halo, '.auth()->user()->name }}
                            @else
                                Seduhan Matcha &amp; Kue Panggang Segar Setiap Hari
                            @endauth
                        </h1>
                        <p>
                            @auth
                                Nikmati kemudahan memesan langsung dari menu. Bayar secara simulasi, lalu ambil di kasir menggunakan kode pengambilan.
                            @else
                                Jelajahi menu racikan khas Kyoto dan dessert pilihan kami. Pesan online dan ambil langsung di outlet.
                            @endauth
                        </p>
                        <div class="hero-actions">
                            <a class="button button-primary-container" href="{{ route('products.index') }}">Pesan Sekarang <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                            @auth
                                @if ($latestOrder)
                                    <a class="button button-glass" href="{{ route('orders.show', $latestOrder) }}">Lacak Pesanan #{{ $latestOrder->id }}</a>
                                @endif
                            @else
                                <a class="button button-glass" href="{{ route('login') }}">Masuk / Daftar</a>
                            @endauth
                        </div>
                    </div>
                </article>
                <article class="hero-slide">
                    <img src="https://images.pexels.com/photos/5946639/pexels-photo-5946639.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1200" alt="Iced Uji Matcha Latte" loading="lazy">
                    <div class="hero-shade"></div>
                    <div class="hero-copy"><span class="design-badge">Minuman Signature</span><h2>Iced Uji Matcha Latte Kyoto</h2><p>Matcha seremonial pilihan dengan susu oat dingin dan buih lembut tanpa pemanis berlebih.</p><a class="button button-primary-container" href="{{ route('products.index') }}">Lihat Menu <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a></div>
                </article>
                <article class="hero-slide">
                    <img src="https://images.pexels.com/photos/1126359/pexels-photo-1126359.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1200" alt="Basque Burnt Cheesecake" loading="lazy">
                    <div class="hero-shade"></div>
                    <div class="hero-copy"><span class="design-badge badge-dessert">Dipanggang Segar Tiap Pagi</span><h2>Basque Burnt Cheesecake Lumer</h2><p>Kue keju panggang karamel dengan bagian tengah lembut dan sajian buah beri segar.</p><a class="button button-primary-container" href="{{ route('products.index') }}">Lihat Menu <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a></div>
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
            <div class="outlet-item"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">location_on</span><div><strong>Outlet Senopati, Jakarta Selatan</strong><span>Jl. Senopati No. 42 · Ambil di kasir</span></div></div>
            <div class="outlet-item"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">schedule</span><div><strong>Buka Setiap Hari, 08:00–22:00 WIB</strong><span>Estimasi penyiapan 5–10 menit</span></div></div>
            <div class="outlet-item"><span class="outlet-icon material-symbols-outlined" aria-hidden="true">qr_code_2</span><div><strong>Ambil Pakai Kode</strong><span>Tanpa antre di kasir</span></div></div>
        </section>

        @if ($latestOrder && in_array($latestOrder->status, ['pending_payment', 'processing', 'ready'], true))
            <a class="active-order-banner" href="{{ route('orders.show', $latestOrder) }}">
                <span class="material-symbols-outlined" aria-hidden="true">receipt_long</span>
                <span><strong>Pesanan #{{ $latestOrder->id }}</strong><small>{{ $latestOrder->status === 'pending_payment' ? 'Menunggu pembayaran' : ($latestOrder->status === 'ready' ? 'Siap diambil di kasir' : 'Sedang disiapkan') }}</small></span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </a>
        @endif

        <section id="katalog-menu" class="home-menu-section">
            <header class="section-header">
                <div><p class="eyebrow">RACIKAN PILIHAN</p><h2>Menu yang bikin hari lebih hangat</h2><p>Pilih minuman artisan dan dessert segar yang dibuat setiap hari.</p></div>
                <a class="text-action" href="{{ route('products.index') }}">Lihat semua menu <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
            </header>
            <div class="menu-showcase-grid">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product, 'compact' => true])
                @empty
                    <div class="empty-state"><h2>Menu sedang disiapkan</h2><p>Silakan kembali lagi nanti.</p></div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
