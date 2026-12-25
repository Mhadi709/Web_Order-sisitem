<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1f4800">
    <title>@yield('title', 'Lapis & Seduh') · Lapis & Seduh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@500;600;700&family=Outfit:wght@400;500;600&family=Source+Code+Pro:wght@500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="site-shell">
    <header class="site-header">
        <div class="header-inner {{ request()->routeIs('login', 'register') ? 'auth-header-inner' : '' }}">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark"><span class="material-symbols-outlined" aria-hidden="true">local_cafe</span></span>
                <span>Lapis <span class="brand-amp">&amp;</span> Seduh</span>
            </a>
            @unless (request()->routeIs('login', 'register'))
                <div class="header-actions">
                    @auth
                        <a class="header-cart" href="{{ route('products.index') }}#keranjang-bayar">
                            <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                            <span>Keranjang ({{ array_sum(session('cart', [])) }})</span>
                        </a>
                    @endauth
                    <button class="menu-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="site-drawer" aria-expanded="false" data-drawer-toggle>
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                        <span>Menu</span>
                    </button>
                </div>
            @endunless
        </div>
    </header>

    <div class="drawer-backdrop" hidden data-drawer-backdrop></div>
    <aside id="site-drawer" class="site-drawer" aria-label="Menu navigasi" aria-hidden="true" inert>
        <div class="drawer-heading">
            <div>
                <strong>
                    @auth
                        {{ auth()->user()->name }}
                    @else
                        Lapis &amp; Seduh
                    @endauth
                </strong>
                <span>
                    @auth
                        {{ auth()->user()->email }}
                    @else
                        Kedai Minuman &amp; Dessert
                    @endauth
                </span>
            </div>
            <button type="button" class="icon-button" aria-label="Tutup menu" data-drawer-close>
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>
        <nav class="drawer-nav" aria-label="Navigasi situs">
            <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')]) @if (request()->routeIs('home')) aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">home</span>Beranda</a>
            <a href="{{ route('products.index') }}" @class(['is-active' => request()->routeIs('products.*', 'cart.*', 'checkout.*')]) @if (request()->routeIs('products.*', 'cart.*', 'checkout.*')) aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">restaurant_menu</span>Menu &amp; Pembayaran</a>
            @auth
                <a href="{{ route('orders.index') }}" @class(['is-active' => request()->routeIs('orders.*')]) @if (request()->routeIs('orders.*')) aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>Lacak Pesanan</a>
                <a href="{{ route('profile.show') }}" @class(['is-active' => request()->routeIs('profile.*')]) @if (request()->routeIs('profile.*')) aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">person</span>Profil Saya</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}"><span class="material-symbols-outlined" aria-hidden="true">dashboard</span>Admin</a>
                @endif
            @endauth
        </nav>
        <div class="drawer-bottom">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="drawer-logout" type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span>Keluar dari Akun</button>
                </form>
            @else
                <a class="button button-primary button-wide" href="{{ route('register') }}">Daftar Akun</a>
                <a class="button button-outline button-wide" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </aside>

    @if (! request()->routeIs('login', 'register'))
        <main class="page-main">
        @if (session('success'))
            <div class="alert success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error" role="alert">
                <strong>Mohon periksa kembali:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
        </main>

        <footer class="site-footer">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a class="brand" href="{{ route('home') }}">
                        <span class="brand-mark"><span class="material-symbols-outlined" aria-hidden="true">local_cafe</span></span>
                        <span>Lapis <span class="brand-amp">&amp;</span> Seduh</span>
                    </a>
                    <p>Kedai Minuman &amp; Dessert</p>
                    <strong>Outlet Senopati</strong>
                    <span>Jl. Senopati No. 42, Jakarta Selatan</span>
                    <span>Buka setiap hari · 08:00–22:00 WIB</span>
                </div>
                <div>
                    <h2>Jelajahi</h2>
                    <a href="{{ route('products.index') }}">Menu minuman &amp; dessert</a>
                    <a href="{{ route('home') }}#lokasi-outlet">Lokasi outlet</a>
                    <a href="{{ route('home') }}#sorotan-utama">Tentang kami</a>
                </div>
                <div>
                    <h2>Bantuan &amp; Pesanan</h2>
                    <a href="{{ route('products.index') }}">Cara memesan</a>
                    @auth<a href="{{ route('orders.index') }}">Lacak pesanan</a>@else<a href="{{ route('login') }}">Masuk untuk lacak pesanan</a>@endauth
                    <a href="{{ route('home') }}#lokasi-outlet">Jam operasional</a>
                </div>
                <div>
                    <h2>Informasi</h2>
                    <span>Menu dibuat segar setiap hari.</span>
                    <span>Ambil pesanan di kasir outlet.</span>
                    <span>Pembayaran pada demo ini bersifat simulasi.</span>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} Lapis &amp; Seduh</span>
                <span>Diracik dengan sepenuh hati di Senopati.</span>
            </div>
        </footer>
    @else
        @yield('auth-content')
    @endif

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
