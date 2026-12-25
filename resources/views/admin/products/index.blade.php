@extends('layouts.app')

@section('title', 'Admin · Produk')

@section('content')
    <div class="section-heading">
        <div><p class="eyebrow">PENGELOLAAN</p><h1>Produk</h1></div>
        <div class="heading-actions">
            <a class="button button-outline" href="{{ route('admin.orders.index') }}">Kelola pesanan</a>
            <a class="button" href="{{ route('admin.products.create') }}">Tambah produk</a>
        </div>
    </div>
    <div class="panel table-wrap">
        <table>
            <thead><tr><th>Produk</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ 'Rp '.number_format((float) $product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td>
                            <div class="table-actions">
                                <a class="text-link" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                @if ($product->is_active)
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="link-button danger-link" type="submit">Nonaktifkan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $products->links() }}</div>
@endsection
