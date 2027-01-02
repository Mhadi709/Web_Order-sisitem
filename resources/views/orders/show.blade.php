@extends('layouts.app')

@section('title', __('Lacak Pesanan').' #'.$order->id)

@section('content')
    <div class="commerce-page">
        <nav class="breadcrumbs" aria-label="{{ __('Breadcrumb') }}"><a href="{{ route('orders.index') }}">{{ __('Pesanan Saya') }}</a><span>/</span>{{ __('Pesanan') }} #{{ $order->id }}</nav>
        <header class="commerce-heading">
            <div><p class="eyebrow">{{ __('LACAK PESANAN') }}</p><h1>{{ __('Pesanan') }} #{{ $order->id }}</h1><p>{{ $order->pickup_location }} · {{ __('Dibuat') }} {{ $order->created_at->format('d M Y, H:i') }}</p></div>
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
            <span class="status-chip status-{{ $order->status }}">{{ $statusLabel }}</span>
        </header>

        @if ($order->status !== 'cancelled')
            <section class="tracking-layout">
                <article class="commerce-card tracking-card">
                    <div class="tracking-card-heading"><div><p class="eyebrow">{{ __('PROGRES PESANAN') }}</p><h2>{{ __('Pesanan Anda sedang') }} {{ $order->status === 'ready' || $order->status === 'completed' ? __('menunggu di kasir') : ($order->status === 'processing' ? __('disiapkan') : __('menunggu pembayaran')) }}</h2></div><span class="status-chip status-{{ $order->status }}">{{ $statusLabel }}</span></div>
                    @php
                        $currentStepIndex = match ($order->status) {
                            'pending_payment' => 0,
                            'processing' => 1,
                            default => null,
                        };
                        $completedStepIndexes = match ($order->status) {
                            'processing' => [0],
                            'ready' => [0, 1, 2],
                            'completed' => [0, 1, 2, 3],
                            default => [],
                        };
                        $progressWidth = match ($order->status) {
                            'processing' => '25%',
                            'ready' => '50%',
                            'completed' => '75%',
                            default => '0%',
                        };
                    @endphp
                    <div class="progress-steps" role="list" aria-label="{{ __('Progres status pesanan') }}" style="--progress-width: {{ $progressWidth }};">
                        @foreach ([
                            ['label' => __('Diterima'), 'icon' => 'receipt_long'],
                            ['label' => __('Disiapkan'), 'icon' => 'coffee_maker'],
                            ['label' => __('Siap Diambil'), 'icon' => 'storefront'],
                            ['label' => __('Selesai'), 'icon' => 'task_alt'],
                        ] as $index => $step)
                            @php
                                $isComplete = in_array($index, $completedStepIndexes, true)
                                    && ($index !== 0 || $order->payment_status === 'paid');
                                $isCurrent = $index === $currentStepIndex;
                            @endphp
                            <div class="progress-step {{ $isComplete ? 'is-done' : ($isCurrent ? 'is-current' : '') }}" role="listitem" @if ($isCurrent) aria-current="step" @endif>
                                <span class="progress-icon material-symbols-outlined" aria-hidden="true">{{ $step['icon'] }}</span>
                                <strong>{{ $step['label'] }}</strong>
                            </div>
                        @endforeach
                    </div>
                    @if ($order->payment_status === 'pending')
                        <div class="payment-demo-note"><span class="material-symbols-outlined" aria-hidden="true">info</span><p><strong>{{ __('Pembayaran masih menunggu konfirmasi.') }}</strong><br>{{ __('Pilih tombol simulasi di bawah untuk meneruskan pesanan.') }}</p></div>
                    @endif
                    <div class="order-detail-items">
                        <h2>{{ __('Rincian Pesanan') }}</h2>
                        @foreach ($order->items as $item)
                            <div class="summary-row">
                                <span>
                                    {{ $item->quantity }}× {{ $item->product_name }}@if ($item->variant_name) · {{ $item->variant_name }}@endif
                                    @if ($item->sugar_level)
                                        <small class="order-item-option">{{ __('Gula') }}: {{ __(['normal' => 'Gula normal', 'less' => 'Gula lebih sedikit', 'none' => 'Tanpa gula'][$item->sugar_level]) }}</small>
                                    @endif
                                    @if ($item->order_note)
                                        <small class="order-item-option">{{ __('Catatan') }}: {{ $item->order_note }}</small>
                                    @endif
                                </span>
                                <strong>{{ 'Rp '.number_format((float) $item->line_total, 0, ',', '.') }}</strong>
                            </div>
                        @endforeach
                        <div class="summary-row summary-grand"><span>{{ __('Total') }}</span><strong>{{ 'Rp '.number_format((float) $order->total_amount, 0, ',', '.') }}</strong></div>
                    </div>
                </article>

                <aside class="commerce-card pickup-code-card">
                    <span class="pickup-code-icon material-symbols-outlined" aria-hidden="true">{{ $order->status === 'ready' || $order->status === 'completed' ? 'qr_code_2' : 'schedule' }}</span>
                    @if ($order->status === 'ready' || $order->status === 'completed')
                        <p class="eyebrow">{{ __('TUNJUKKAN KE KASIR') }}</p><h2>{{ __('Kode Pengambilan') }}</h2><p>{{ __('Sebutkan atau tunjukkan kode ini kepada kasir Outlet Senopati.') }}</p>
                        <div class="pickup-code-value" data-pickup-code>{{ $order->pickup_code }}</div>
                        <span class="pickup-code-name">{{ __('Atas nama') }}: {{ $order->user->name }}</span>
                        <button class="button button-primary button-wide" type="button" data-copy-code="{{ $order->pickup_code }}" data-copied-label="{{ __('Kode berhasil disalin') }}" data-copy-fallback-label="{{ __('Salin manual') }}"><span class="material-symbols-outlined" aria-hidden="true">content_copy</span><span data-copy-label>{{ __('Salin Kode') }}</span></button>
                    @elseif ($order->status === 'pending_payment')
                        <p class="eyebrow">{{ __('SELANGKAH LAGI') }}</p><h2>{{ __('Konfirmasi Pembayaran') }}</h2><p>{{ __('Setelah pembayaran simulasi dikonfirmasi, pesanan akan masuk ke proses penyiapan.') }}</p>
                        <form action="{{ route('orders.pay', $order) }}" method="POST" class="button-form">
                            @csrf
                            <button class="button button-primary button-wide" type="submit">{{ __('Bayar Simulasi') }}</button>
                        </form>
                    @else
                        <p class="eyebrow">{{ __('PESANAN DITERIMA') }}</p><h2>{{ __('Sedang Disiapkan') }}</h2><p>{{ __('Kode pengambilan akan aktif saat pesanan siap diambil di kasir.') }}</p>
                        <div class="pickup-code-pending"><span class="material-symbols-outlined" aria-hidden="true">lock</span><span>{{ __('Kode tersedia setelah siap') }}</span></div>
                    @endif
                </aside>
            </section>
        @else
            <section class="commerce-card cancelled-card"><span class="material-symbols-outlined" aria-hidden="true">cancel</span><h2>{{ __('Pesanan dibatalkan') }}</h2><p>{{ __('Stok sudah dikembalikan ke menu. Silakan buat pesanan baru bila diperlukan.') }}</p></section>
        @endif
    </div>
@endsection
