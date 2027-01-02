<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
        <div class="header-inner {{ request()->routeIs('login', 'register', 'email.verification.show') ? 'auth-header-inner' : '' }}">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark"><span class="material-symbols-outlined" aria-hidden="true">local_cafe</span></span>
                <span>Lapis <span class="brand-amp">&amp;</span> Seduh</span>
            </a>
            @unless (request()->routeIs('login', 'register', 'email.verification.show'))
                <div class="header-actions">
                    @auth
                        <a class="header-cart" href="{{ route('products.index') }}#keranjang-bayar">
                            <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                            <span>{{ __('Keranjang') }} ({{ \App\Support\Cart::totalQuantity(session('cart', [])) }})</span>
                        </a>
                    @endauth
                    <button class="menu-toggle" type="button" aria-label="{{ __('Buka menu navigasi') }}" aria-controls="site-drawer" aria-expanded="false" data-drawer-toggle>
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                        <span>{{ __('Menu') }}</span>
                    </button>
                </div>
            @endunless
        </div>
    </header>

    <div class="drawer-backdrop" hidden data-drawer-backdrop></div>
    <aside id="site-drawer" class="site-drawer" aria-label="{{ __('Menu navigasi') }}" aria-hidden="true" inert>
        <div class="drawer-heading">
            <div>
                <strong>
                    @auth
                        {{ auth()->user()->name }}
                    @else
                        Lapis &amp; Seduh
                    @endauth
                </strong>
                @auth
                    <span>{{ auth()->user()->email }}</span>
                @endauth
            </div>
            <button type="button" class="icon-button" aria-label="{{ __('Tutup menu') }}" data-drawer-close>
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>
        <nav class="drawer-nav" aria-label="{{ __('Navigasi situs') }}">
            <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')]) @if (request()->routeIs('home')) aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">home</span>{{ __('Beranda') }}</a>
            <a href="{{ route('products.index') }}" @class(['is-active' => request()->routeIs('products.*', 'cart.*', 'checkout.*')]) @if (request()->routeIs('products.*', 'cart.*', 'checkout.*')) aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">restaurant_menu</span>@auth{{ __('Menu & Pembayaran') }}@else{{ __('Menu Pilihan') }}@endauth</a>
            @guest
                <button class="drawer-nav-action" type="button" data-outlet-open aria-haspopup="dialog">
                    <span class="material-symbols-outlined" aria-hidden="true">location_on</span>{{ __('Lokasi & Jam Buka') }}
                </button>
            @endguest
            @auth
                <a href="{{ route('orders.index') }}" @class(['is-active' => request()->routeIs('orders.*')]) @if (request()->routeIs('orders.*')) aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>{{ __('Lacak Pesanan') }}</a>
                <a href="{{ route('profile.show') }}" @class(['is-active' => request()->routeIs('profile.*')]) @if (request()->routeIs('profile.*')) aria-current="page" @endif><span class="material-symbols-outlined" aria-hidden="true">person</span>{{ __('Profil Saya') }}</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.products.index') }}"><span class="material-symbols-outlined" aria-hidden="true">dashboard</span>{{ __('Admin') }}</a>
                @endif
            @endauth
        </nav>
        <div class="drawer-bottom">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="drawer-logout" type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span>{{ __('Keluar dari Akun') }}</button>
                </form>
            @else
                <a class="button button-primary button-wide" href="{{ route('register') }}">{{ __('Daftar Akun') }}</a>
                <a class="button button-outline button-wide" href="{{ route('login') }}">{{ __('Masuk') }}</a>
            @endauth
        </div>
    </aside>

    @if (! request()->routeIs('login', 'register', 'email.verification.show'))
        <main class="page-main">
        @if (session('success'))
            <div class="alert success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error" role="alert">
                <strong>{{ __('Mohon periksa kembali:') }}</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
        </main>

        @include('partials.site-footer')
    @else
        @yield('auth-content')
    @endif

    <dialog class="site-modal outlet-modal" aria-labelledby="outlet-modal-title" data-outlet-modal>
        <div class="site-modal-heading">
            <div>
                <span class="section-eyebrow">{{ __('Outlet Senopati') }}</span>
                <h2 id="outlet-modal-title">{{ __('Informasi Outlet') }}</h2>
            </div>
            <button class="icon-button" type="button" aria-label="{{ __('Tutup') }}" data-modal-close>
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </div>
        <div class="outlet-modal-details">
            <p><span class="material-symbols-outlined" aria-hidden="true">location_on</span><span><strong>{{ __('Alamat') }}</strong><br>Jl. Senopati No. 42, Jakarta Selatan</span></p>
            <p><span class="material-symbols-outlined" aria-hidden="true">schedule</span><span><strong>{{ __('Jam Operasional') }}</strong><br>{{ __('Setiap hari, 08:00–22:00 WIB') }}</span></p>
            <p><span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span><span><strong>{{ __('Pengambilan Pesanan') }}</strong><br>{{ __('Tunjukkan kode pengambilan kepada kasir. Estimasi penyiapan 5–10 menit.') }}</span></p>
        </div>
        <a class="button button-primary button-wide" href="https://www.google.com/maps/search/?api=1&amp;query=Jl.+Senopati+No.+42,+Jakarta+Selatan" target="_blank" rel="noopener noreferrer">
            {{ __('Buka Peta') }} <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span>
        </a>
    </dialog>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
