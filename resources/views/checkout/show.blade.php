@extends('layouts.app')

@section('title', __('Pembayaran'))

@section('content')
    <div class="commerce-page">
        <header class="commerce-heading"><div><p class="eyebrow">{{ __('LANGKAH TERAKHIR') }}</p><h1>{{ __('Pembayaran & Pengambilan') }}</h1><p>{{ __('Isi kontak yang bisa dihubungi, lalu konfirmasi pesananmu.') }}</p></div><a class="text-action" href="{{ route('cart.show') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>{{ __('Kembali ke Keranjang') }}</a></header>
        <div class="commerce-layout">
            <section class="commerce-card checkout-card">
                <div class="commerce-card-title"><div><h2>{{ __('Informasi Pemesan') }}</h2><p>{{ __('Pesanan disiapkan untuk diambil di kasir.') }}</p></div><span class="material-symbols-outlined" aria-hidden="true">person</span></div>
                <form action="{{ route('checkout.store') }}" method="POST" class="design-form">
                    @csrf
                    <label for="phone">{{ __('Nomor WhatsApp') }}</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone) }}" maxlength="30" autocomplete="tel" required>
                    <div class="pickup-card"><span class="material-symbols-outlined" aria-hidden="true">location_on</span><div><strong>{{ __('Outlet Senopati, Jakarta Selatan') }}</strong><span>Jl. Senopati No. 42 · {{ __('Ambil di kasir') }}</span></div></div>
                    <div class="payment-demo-note"><span class="material-symbols-outlined" aria-hidden="true">info</span><p><strong>{{ __('Pembayaran simulasi') }}</strong><br>{{ __('Setelah pesanan dibuat, pilih tombol konfirmasi simulasi di halaman detail. Tidak ada transaksi uang sungguhan.') }}</p></div>
                    <button class="button button-primary button-wide" type="submit">{{ __('Buat Pesanan') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
                </form>
            </section>
            <aside class="commerce-card order-summary">
                <p class="eyebrow">{{ __('RINGKASAN') }}</p><h2>{{ __('Pesananmu') }}</h2>
                @php($total = 0)
                @foreach ($cartItems as $item)
                    @php($total += $item['line_total'])
                    <div class="summary-row">
                        <span>{{ $item['quantity'] }}× {{ $item['product']->name }}@if ($item['variant']) · {{ $item['variant']->name }}@endif</span>
                        <strong>{{ 'Rp '.number_format($item['line_total'] / 100, 0, ',', '.') }}</strong>
                    </div>
                    <div class="summary-row checkout-item-option">
                        <span>{{ __('Gula') }}: {{ __(['normal' => 'Gula normal', 'less' => 'Gula lebih sedikit', 'none' => 'Tanpa gula'][$item['sugar_level']]) }}</span>
                        @if ($item['order_note'] !== '')
                            <span>{{ __('Catatan') }}: {{ $item['order_note'] }}</span>
                        @endif
                    </div>
                @endforeach
                <div class="summary-row"><span>{{ __('Pengambilan') }}</span><strong>{{ __('Outlet Senopati') }}</strong></div>
                <div class="summary-row summary-grand"><span>Total</span><strong>{{ 'Rp '.number_format($total / 100, 0, ',', '.') }}</strong></div>
                <p class="summary-note">{{ __('Kode pengambilan akan tersedia pada detail pesanan.') }}</p>
            </aside>
        </div>
    </div>
@endsection
