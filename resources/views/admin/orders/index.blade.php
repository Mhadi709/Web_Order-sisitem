@extends('layouts.app')

@section('title', 'Admin · Pesanan')

@section('content')
    <div class="section-heading">
        <div><p class="eyebrow">PENGELOLAAN</p><h1>Pesanan pelanggan</h1></div>
        <a class="button button-outline" href="{{ route('admin.products.index') }}">Kelola produk</a>
    </div>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Ubah status</th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}<small>{{ $order->created_at->format('d M Y') }}</small></td>
                        <td>{{ $order->user->name }}<small>{{ $order->user->email }}</small></td>
                        <td>{{ 'Rp '.number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                        <td>{{ str($order->payment_status)->title() }}</td>
                        <td><span class="status status-{{ $order->status }}">{{ str($order->status)->replace('_', ' ')->title() }}</span></td>
                        <td>
                            @if ($order->status === 'pending_payment')
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline-status-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button class="button button-small button-danger" type="submit">Batalkan</button>
                                </form>
                            @elseif ($order->payment_status === 'paid' && in_array($order->status, ['processing', 'ready'], true))
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline-status-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $order->status === 'processing' ? 'ready' : 'completed' }}">
                                    <button class="button button-small" type="submit">{{ $order->status === 'processing' ? 'Siap diambil' : 'Selesaikan' }}</button>
                                </form>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $orders->links() }}</div>
@endsection
