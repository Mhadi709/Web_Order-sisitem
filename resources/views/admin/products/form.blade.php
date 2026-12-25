@extends('layouts.app')

@section('title', $product->exists ? 'Edit produk' : 'Tambah produk')

@section('content')
    <div class="breadcrumbs"><a href="{{ route('admin.products.index') }}">Admin · Produk</a><span>/</span>{{ $product->exists ? 'Edit' : 'Tambah' }}</div>
    <section class="form-card">
        <p class="eyebrow">KATALOG</p>
        <h1>{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1>
        <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" class="stack-form">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif
            <label for="name">Nama produk</label>
            <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" maxlength="180" required>
            <label for="category">Kategori menu</label>
            <select id="category" name="category" required>
                <option value="minuman" @selected(old('category', $product->category ?? 'minuman') === 'minuman')>Minuman Signature</option>
                <option value="dessert" @selected(old('category', $product->category) === 'dessert')>Dessert &amp; Tart</option>
            </select>
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4" maxlength="5000">{{ old('description', $product->description) }}</textarea>
            <label for="image_url">URL atau path foto menu (opsional)</label>
            <input id="image_url" name="image_url" type="text" value="{{ old('image_url', $product->image_url) }}" maxlength="2048" placeholder="https://... atau /images/design/...jpg">
            <div class="form-grid">
                <div class="stack-form">
                    <label for="price">Harga (Rp)</label>
                    <input id="price" name="price" type="number" min="0.01" step="0.01" value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="stack-form">
                    <label for="stock">Stok</label>
                    <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}" required>
                </div>
            </div>
            <label class="checkbox-row"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))> Aktif dan tampil di katalog</label>
            <div class="heading-actions">
                <button class="button" type="submit">Simpan produk</button>
                <a class="button button-outline" href="{{ route('admin.products.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
