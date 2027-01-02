<article class="menu-card" data-menu-card data-category="{{ $product->category }}">
    <a class="menu-card-photo" href="{{ route('products.show', $product) }}">
        @if ($product->imageSource())
            <img src="{{ $product->imageSource() }}" alt="{{ $product->name }}" loading="lazy" data-fallback-image>
        @endif
        <span class="photo-placeholder material-symbols-outlined" aria-hidden="true" data-fallback-placeholder @if ($product->imageSource()) hidden @endif>{{ $product->category === 'dessert' ? 'cake' : 'local_cafe' }}</span>
    </a>
    <div class="menu-card-body">
        <div class="menu-card-meta">
            @if ($product->name === 'Iced Uji Matcha Latte')
                <span class="menu-category is-popular">{{ __('Terlaris') }}</span>
            @else
                <span class="menu-category {{ $product->category === 'dessert' ? 'is-dessert' : '' }}">{{ $product->category === 'dessert' ? 'Dessert' : 'Minuman' }}</span>
            @endif
            <span class="stock-label">{{ __('Stok') }}: {{ $product->stock }} {{ $product->category === 'dessert' ? __('potong') : __('gelas') }}</span>
        </div>
        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        <p>{{ $product->description }}</p>
        <div class="menu-card-footer">
            <strong>{{ 'Rp '.number_format((float) $product->price, 0, ',', '.') }}</strong>
            @auth
                @if ($product->variants->isNotEmpty())
                    <a class="add-button" href="{{ route('products.show', $product) }}">{{ __('Pilih ukuran') }} <span aria-hidden="true">→</span></a>
                @else
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button class="add-button" type="submit"><span class="material-symbols-outlined" aria-hidden="true">add</span>{{ __('Tambah') }}</button>
                    </form>
                @endif
            @else
                <a class="add-button" href="{{ route('login') }}">{{ __('Pesan') }} <span aria-hidden="true">→</span></a>
            @endauth
        </div>
    </div>
</article>
