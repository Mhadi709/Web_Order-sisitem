<footer class="site-footer">
    <div class="footer-grid">
        <section class="footer-brand">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark"><span class="material-symbols-outlined" aria-hidden="true">local_cafe</span></span>
                <span>Lapis <span class="brand-amp">&amp;</span> Seduh</span>
            </a>
            <p>{{ __('Kedai Minuman & Dessert') }}</p>
            <strong>{{ __('Outlet Senopati') }}</strong>
            <span>Jl. Senopati No. 42, Jakarta Selatan</span>
            <span>{{ __('Buka setiap hari · 08:00–22:00 WIB') }}</span>
            <nav class="footer-socials" aria-label="{{ __('Ikuti kami') }}">
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2Zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm5.25-3.25a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5Z"/></svg>
                </a>
                <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.6 7.1a7.1 7.1 0 0 1-4.4-1.6v8.1a6.1 6.1 0 1 1-5.3-6v3.2a2.9 2.9 0 1 0 2.1 2.8V2h3.2c.2 2 1.7 3.6 3.7 3.9v1.2h.7Z"/></svg>
                </a>
                <a href="https://wa.me/?text=Hello%20Lapis%20%26%20Seduh" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a9.8 9.8 0 0 0-8.4 14.8L2 22l5.3-1.5A10 10 0 1 0 12 2Zm0 17.9a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.9.9-3-.2-.3A8 8 0 1 1 12 19.9Zm4.4-5.9c-.2-.1-1.3-.7-1.5-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.8.9-.1.2-.3.2-.5.1-.2-.1-.9-.3-1.8-1.1-.7-.6-1.1-1.3-1.3-1.5-.1-.2 0-.4.1-.5l.4-.4.2-.4v-.4c-.1-.1-.5-1.2-.7-1.6-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 1.9s.8 2.2.9 2.3c.1.2 1.6 2.5 3.8 3.4.5.2.9.4 1.2.4.5.2 1 .1 1.4.1.4-.1 1.3-.5 1.5-1 .2-.5.2-.9.2-1 0-.1-.2-.2-.4-.3Z"/></svg>
                </a>
            </nav>
        </section>

        <section>
            <h2>{{ __('Jelajahi') }}</h2>
            <a href="{{ route('products.index') }}">{{ __('Menu minuman & dessert') }}</a>
            <a href="{{ route('home') }}#sorotan-utama">{{ __('Tentang kami') }}</a>
            <a href="{{ route('home') }}#lokasi-outlet">{{ __('Lokasi outlet') }}</a>
        </section>

        <section>
            <h2>{{ __('Bantuan & Pesanan') }}</h2>
            <a href="{{ route('products.index') }}">{{ __('Cara memesan') }}</a>
            @auth
                <a href="{{ route('orders.index') }}">{{ __('Lacak Pesanan') }}</a>
            @else
                <a href="{{ route('login') }}">{{ __('Masuk untuk lacak pesanan') }}</a>
            @endauth
            <a href="{{ route('home') }}#lokasi-outlet">{{ __('Informasi outlet') }}</a>
        </section>

        <section>
            <h2>{{ __('Kepercayaan & Legal') }}</h2>
            <span class="footer-trust-badge"><span class="material-symbols-outlined" aria-hidden="true">verified</span>{{ __('Sertifikasi halal & keamanan pangan') }}</span>
            <span>{{ __('Menu dibuat segar setiap hari.') }}</span>
            <span>{{ __('Pembayaran pada demo ini bersifat simulasi.') }}</span>
            <span>{{ __('Pesanan diambil langsung di kasir outlet.') }}</span>
        </section>
    </div>
    <div class="footer-bottom">
        <span>© {{ date('Y') }} Lapis &amp; Seduh · {{ __('Kedai Minuman & Dessert') }}</span>
        <div class="auth-language-switch" role="group" aria-label="{{ __('Pilihan bahasa') }}">
            @foreach (['id' => 'ID', 'en' => 'EN'] as $locale => $label)
                <form action="{{ route('locale.update', $locale) }}" method="POST">
                    @csrf
                    <button type="submit" aria-pressed="{{ app()->getLocale() === $locale ? 'true' : 'false' }}">{{ $label }}</button>
                </form>
            @endforeach
        </div>
    </div>
</footer>
