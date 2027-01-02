@extends('layouts.app')

@section('title', __('Keranjang'))

@section('content')
    <div class="commerce-page">
        <header class="commerce-heading"><div><p class="eyebrow">{{ __('PESANANMU') }}</p><h1>{{ __('Keranjang') }}</h1><p>{{ __('Periksa kembali menu pilihanmu sebelum melanjutkan.') }}</p></div><a class="text-action" href="{{ route('products.index') }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>{{ __('Lanjut Belanja') }}</a></header>
        @if ($items === [])
            <div class="empty-state"><span class="material-symbols-outlined" aria-hidden="true">shopping_basket</span><h2>{{ __('Keranjangmu masih kosong') }}</h2><p>{{ __('Pilih minuman atau dessert favorit dari menu kami.') }}</p><a class="button button-primary" href="{{ route('products.index') }}">{{ __('Jelajahi Menu') }}</a></div>
        @else
            <div class="commerce-layout">
                <section class="commerce-card cart-list">
                    <div class="commerce-card-title"><h2>{{ __('Item Pesanan') }}</h2><span>{{ count($items) }} {{ __('menu') }}</span></div>
                    @foreach ($items as $item)
                        <article class="cart-row">
                            <a class="cart-photo" href="{{ route('products.show', $item['product']) }}">
                                @if ($item['product']->imageSource())
                                    <img src="{{ $item['product']->imageSource() }}" alt="{{ $item['product']->name }}" data-fallback-image>
                                @endif
                                <span class="photo-placeholder material-symbols-outlined" aria-hidden="true" data-fallback-placeholder @if ($item['product']->imageSource()) hidden @endif>{{ $item['product']->category === 'dessert' ? 'cake' : 'local_cafe' }}</span>
                            </a>
                            <div class="cart-row-info">
                                <a href="{{ route('products.show', $item['product']) }}"><strong>{{ $item['product']->name }}</strong></a>
                                @if ($item['variant'])
                                    <span>{{ $item['variant']->name }}</span>
                                @endif
                                <span>{{ __('Gula') }}: {{ __(['normal' => 'Gula normal', 'less' => 'Gula lebih sedikit', 'none' => 'Tanpa gula'][$item['sugar_level']]) }}</span>
                                @if ($item['order_note'] !== '')
                                    <span>{{ __('Catatan') }}: {{ $item['order_note'] }}</span>
                                @endif
                                <span>{{ 'Rp '.number_format((float) $item['unit_price'], 0, ',', '.') }} / {{ __('per produk') }}</span>
                                <b>{{ 'Rp '.number_format($item['line_total'], 0, ',', '.') }}</b>
                            </div>
                            <div class="cart-row-actions">
                                <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="quantity-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="line_key" value="{{ $item['line_key'] }}">
                                    <input aria-label="{{ __('Jumlah') }} {{ $item['product']->name }}" name="quantity" type="number" min="1" max="{{ $item['max_quantity'] }}" value="{{ $item['quantity'] }}" required>
                                    <button type="submit" class="icon-button" aria-label="{{ __('Perbarui jumlah') }}"><span class="material-symbols-outlined" aria-hidden="true">check</span></button>
                                </form>
                                <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="line_key" value="{{ $item['line_key'] }}">
                                    <button class="remove-link" type="submit"><span class="material-symbols-outlined" aria-hidden="true">delete</span>{{ __('Hapus') }}</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </section>
                <aside class="commerce-card order-summary">
                    <p class="eyebrow">{{ __('RINGKASAN') }}</p><h2>{{ __('Detail Pesanan') }}</h2>
                    <div class="summary-row"><span>{{ __('Subtotal menu') }}</span><strong>{{ 'Rp '.number_format($total, 0, ',', '.') }}</strong></div>
                    <div class="summary-row"><span>{{ __('Pengambilan') }}</span><strong>{{ __('Di kasir outlet') }}</strong></div>
                    <div class="summary-row summary-grand"><span>Total</span><strong>{{ 'Rp '.number_format($total, 0, ',', '.') }}</strong></div>
                    <p class="summary-note">{{ __('Pembayaran demo hanya simulasi. Pesanan diambil di Outlet Senopati.') }}</p>
                    <a class="button button-primary button-wide" href="{{ route('checkout.show') }}">{{ __('Lanjut ke Pembayaran') }} <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                    <a class="button button-outline button-wide" href="{{ route('products.index') }}">{{ __('Tambah Menu Lain') }}</a>
                </aside>
            </div>
        @endif
    </div>
@endsection
