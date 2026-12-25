@extends('layouts.app')

@section('title', 'Lacak Pesanan #'.$order->id)

@section('content')
    <div class="commerce-page">
        <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="{{ route('orders.index') }}">Pesanan Saya</a><span>/</span>Pesanan #{{ $order->id }}</nav>
        <header class="commerce-heading">
            <div><p class="eyebrow">LACAK PESANAN</p><h1>Pesanan #{{ $order->id }}</h1><p>{{ $order->pickup_location }} · Dibuat {{ $order->created_at->format('d M Y, H:i') }}</p></div>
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
            <span class="status-chip status-{{ $order->status }}">{{ $statusLabel }}</span>
        </header>

        @if ($order->status !== 'cancelled')
            <section class="tracking-layout">
                <article class="commerce-card tracking-card">
                    <div class="tracking-card-heading"><div><p class="eyebrow">PROGRES PESANAN</p><h2>Pesanan Anda sedang {{ $order->status === 'ready' || $order->status === 'completed' ? 'menunggu di kasir' : ($order->status === 'processing' ? 'disiapkan' : 'menunggu pembayaran') }}</h2></div><span class="status-chip status-{{ $order->status }}">{{ $statusLabel }}</span></div>
                    <div class="progress-steps">
                        @foreach ([
                            ['label' => 'Diterima', 'icon' => 'receipt_long', 'done' => $order->payment_status === 'paid'],
                            ['label' => 'Disiapkan', 'icon' => 'coffee_maker', 'done' => in_array($order->status, ['ready', 'completed'], true)],
                            ['label' => 'Siap Diambil', 'icon' => 'storefront', 'done' => in_array($order->status, ['ready', 'completed'], true)],
                            ['label' => 'Selesai', 'icon' => 'task_alt', 'done' => $order->status === 'completed'],
                        ] as $step)
                            <div class="progress-step {{ $step['done'] ? 'is-done' : '' }}">
                                <span class="progress-icon material-symbols-outlined" aria-hidden="true">{{ $step['icon'] }}</span>
                                <strong>{{ $step['label'] }}</strong>
                            </div>
                        @endforeach
                    </div>
                    @if ($order->payment_status === 'pending')
                        <div class="payment-demo-note"><span class="material-symbols-outlined" aria-hidden="true">info</span><p><strong>Pembayaran masih menunggu konfirmasi.</strong><br>Pilih tombol simulasi di bawah untuk meneruskan pesanan.</p></div>
                    @endif
                    <div class="order-detail-items">
                        <h2>Rincian Pesanan</h2>
                        @foreach ($order->items as $item)
                            <div class="summary-row"><span>{{ $item->quantity }}× {{ $item->product_name }}</span><strong>{{ 'Rp '.number_format((float) $item->line_total, 0, ',', '.') }}</strong></div>
                        @endforeach
                        <div class="summary-row summary-grand"><span>Total</span><strong>{{ 'Rp '.number_format((float) $order->total_amount, 0, ',', '.') }}</strong></div>
                    </div>
                </article>

                <aside class="commerce-card pickup-code-card">
                    <span class="pickup-code-icon material-symbols-outlined" aria-hidden="true">{{ $order->status === 'ready' || $order->status === 'completed' ? 'qr_code_2' : 'schedule' }}</span>
                    @if ($order->status === 'ready' || $order->status === 'completed')
                        <p class="eyebrow">TUNJUKKAN KE KASIR</p><h2>Kode Pengambilan</h2><p>Sebutkan atau tunjukkan kode ini kepada kasir Outlet Senopati.</p>
                        <div class="pickup-code-value" data-pickup-code>{{ $order->pickup_code }}</div>
                        <span class="pickup-code-name">Atas nama: {{ $order->user->name }}</span>
                        <button class="button button-primary button-wide" type="button" data-copy-code="{{ $order->pickup_code }}"><span class="material-symbols-outlined" aria-hidden="true">content_copy</span><span data-copy-label>Salin Kode</span></button>
                    @elseif ($order->status === 'pending_payment')
                        <p class="eyebrow">SELANGKAH LAGI</p><h2>Konfirmasi Pembayaran</h2><p>Setelah pembayaran simulasi dikonfirmasi, pesanan akan masuk ke proses penyiapan.</p>
                        <form action="{{ route('orders.pay', $order) }}" method="POST" class="button-form">
                            @csrf
                            <button class="button button-primary button-wide" type="submit">Bayar Simulasi</button>
                        </form>
                    @else
                        <p class="eyebrow">PESANAN DITERIMA</p><h2>Sedang Disiapkan</h2><p>Kode pengambilan akan aktif saat pesanan siap diambil di kasir.</p>
                        <div class="pickup-code-pending"><span class="material-symbols-outlined" aria-hidden="true">lock</span><span>Kode tersedia setelah siap</span></div>
                    @endif
                </aside>
            </section>
        @else
            <section class="commerce-card cancelled-card"><span class="material-symbols-outlined" aria-hidden="true">cancel</span><h2>Pesanan dibatalkan</h2><p>Stok sudah dikembalikan ke menu. Silakan buat pesanan baru bila diperlukan.</p></section>
        @endif
    </div>
@endsection
