@extends('layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')
    <div class="commerce-page">
        <header class="commerce-heading"><div><p class="eyebrow">PESANAN ANDA</p><h1>Lacak Status Pesanan</h1><p>Pantau proses penyiapan dan kode pengambilan pesanan Anda.</p></div><a class="button button-outline" href="{{ route('products.index') }}">Pesan Menu</a></header>
        @if ($orders->isEmpty())
            <div class="empty-state"><span class="material-symbols-outlined" aria-hidden="true">receipt_long</span><h2>Belum ada pesanan</h2><p>Pesanan yang dibuat akan muncul di sini untuk Anda lacak.</p><a class="button button-primary" href="{{ route('products.index') }}">Lihat Menu</a></div>
        @else
            <div class="order-list">
                @foreach ($orders as $order)
                    @php
                        $statusLabel = match ($order->status) {
                            'pending_payment' => 'Menunggu Pembayaran',
                            'processing' => 'Sedang Disiapkan',
                            'ready' => 'Siap Diambil di Kasir',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            default => str($order->status)->replace('_', ' ')->title(),
                        };
                    @endphp
                    <a class="order-list-card" href="{{ route('orders.show', $order) }}">
                        <div class="order-list-icon material-symbols-outlined" aria-hidden="true">{{ $order->status === 'ready' ? 'storefront' : 'receipt_long' }}</div>
                        <div class="order-list-main"><div class="order-list-title"><strong>Pesanan #{{ $order->id }}</strong><span class="status-chip status-{{ $order->status }}">{{ $statusLabel }}</span></div><span>{{ $order->items_count }} menu · {{ $order->created_at->format('d M Y, H:i') }}</span></div>
                        <div class="order-list-total"><strong>{{ 'Rp '.number_format((float) $order->total_amount, 0, ',', '.') }}</strong><span>{{ $order->pickup_location }}</span></div>
                        <span class="material-symbols-outlined order-list-arrow" aria-hidden="true">chevron_right</span>
                    </a>
                @endforeach
            </div>
            <div class="pagination">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
