<article class="menu-card" data-menu-card data-category="{{ $product->category }}">
    <a class="menu-card-photo" href="{{ route('products.show', $product) }}">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" data-fallback-image>
        @endif
        <span class="photo-placeholder material-symbols-outlined" aria-hidden="true" data-fallback-placeholder @if ($product->image_url) hidden @endif>{{ $product->category === 'dessert' ? 'cake' : 'local_cafe' }}</span>
        <span class="menu-category">{{ $product->category === 'dessert' ? 'Dessert' : 'Minuman' }}</span>
    </a>
    <div class="menu-card-body">
        <div class="menu-card-title-row">
            <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
            <span class="stock-label">{{ $product->stock }} tersedia</span>
        </div>
        <p>{{ $product->description }}</p>
        <div class="menu-card-footer">
            <strong>{{ 'Rp '.number_format((float) $product->price, 0, ',', '.') }}</strong>
            <form action="{{ route('cart.add', $product) }}" method="POST">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button class="add-button" type="submit"><span class="material-symbols-outlined" aria-hidden="true">add</span>Tambah</button>
            </form>
        </div>
    </div>
</article>
