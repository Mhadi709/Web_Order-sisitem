@extends('layouts.app')

@section('title', __('Lacak Pesanan'))

@section('content')
    <div class="commerce-page">
        <header class="commerce-heading"><div><p class="eyebrow">{{ __('PESANAN ANDA') }}</p><h1>{{ __('Lacak Status Pesanan') }}</h1><p>{{ __('Pantau proses penyiapan dan kode pengambilan pesanan Anda.') }}</p></div><a class="button button-outline" href="{{ route('products.index') }}">{{ __('Pesan Menu') }}</a></header>
        @if ($orders->isEmpty())
            <div class="empty-state"><span class="material-symbols-outlined" aria-hidden="true">receipt_long</span><h2>{{ __('Belum ada pesanan') }}</h2><p>{{ __('Pesanan yang dibuat akan muncul di sini untuk Anda lacak.') }}</p><a class="button button-primary" href="{{ route('products.index') }}">{{ __('Lihat Menu') }}</a></div>
        @else
            <div class="order-list">
                @foreach ($orders as $order)
                    @php
                        $statusLabel = match ($order->status) {
                            'pending_payment' => __('Menunggu Pembayaran'),
                            'processing' => __('Sedang Disiapkan'),
                            'ready' => __('Siap Diambil di Kasir'),
                            'completed' => __('Selesai'),
                            'cancelled' => __('Dibatalkan'),
                            default => str($order->status)->replace('_', ' ')->title(),
                        };
                    @endphp
                    <a class="order-list-card" href="{{ route('orders.show', $order) }}">
                        <div class="order-list-icon material-symbols-outlined" aria-hidden="true">{{ $order->status === 'ready' ? 'storefront' : 'receipt_long' }}</div>
                        <div class="order-list-main"><div class="order-list-title"><strong>{{ __('Pesanan') }} #{{ $order->id }}</strong><span class="status-chip status-{{ $order->status }}">{{ $statusLabel }}</span></div><span>{{ $order->items_count }} {{ __('menu') }} · {{ $order->created_at->format('d M Y, H:i') }}</span></div>
                        <div class="order-list-total"><strong>{{ 'Rp '.number_format((float) $order->total_amount, 0, ',', '.') }}</strong><span>{{ $order->pickup_location }}</span></div>
                        <span class="material-symbols-outlined order-list-arrow" aria-hidden="true">chevron_right</span>
                    </a>
                @endforeach
            </div>
            <div class="pagination">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
