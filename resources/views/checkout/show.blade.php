@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="commerce-page">
        <header class="commerce-heading"><div><p class="eyebrow">LANGKAH TERAKHIR</p><h1>Pembayaran &amp; Pengambilan</h1><p>Isi kontak yang bisa dihubungi, lalu konfirmasi pesananmu.</p></div><a class="text-action" href="{{ route('cart.show') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>Kembali ke Keranjang</a></header>
        <div class="commerce-layout">
            <section class="commerce-card checkout-card">
                <div class="commerce-card-title"><div><h2>Informasi Pemesan</h2><p>Pesanan disiapkan untuk diambil di kasir.</p></div><span class="material-symbols-outlined" aria-hidden="true">person</span></div>
                <form action="{{ route('checkout.store') }}" method="POST" class="design-form">
                    @csrf
                    <label for="phone">Nomor WhatsApp</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone) }}" maxlength="30" autocomplete="tel" required>
                    <div class="pickup-card"><span class="material-symbols-outlined" aria-hidden="true">location_on</span><div><strong>Outlet Senopati, Jakarta Selatan</strong><span>Jl. Senopati No. 42 · Ambil di kasir</span></div></div>
                    <div class="payment-demo-note"><span class="material-symbols-outlined" aria-hidden="true">info</span><p><strong>Pembayaran simulasi</strong><br>Setelah pesanan dibuat, pilih tombol konfirmasi simulasi di halaman detail. Tidak ada transaksi uang sungguhan.</p></div>
                    <button class="button button-primary button-wide" type="submit">Buat Pesanan <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
                </form>
            </section>
            <aside class="commerce-card order-summary">
                <p class="eyebrow">RINGKASAN</p><h2>Pesananmu</h2>
                @php($total = 0)
                @foreach ($cart as $productId => $quantity)
                    @php($product = $products->get($productId))
                    @if ($product && $product->is_active)
                        @php($line = (int) round((float) $product->price * 100) * $quantity)
                        @php($total += $line)
                        <div class="summary-row"><span>{{ $quantity }}× {{ $product->name }}</span><strong>{{ 'Rp '.number_format($line / 100, 0, ',', '.') }}</strong></div>
                    @endif
                @endforeach
                <div class="summary-row"><span>Pengambilan</span><strong>Outlet Senopati</strong></div>
                <div class="summary-row summary-grand"><span>Total</span><strong>{{ 'Rp '.number_format($total / 100, 0, ',', '.') }}</strong></div>
                <p class="summary-note">Kode pengambilan akan tersedia pada detail pesanan.</p>
            </aside>
        </div>
    </div>
@endsection
