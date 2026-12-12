<article class="card product-card">
    <a href="{{ route('shop.show', $product) }}" class="product-image">
        @if($product->image)<img class="{{ str_starts_with($product->image, 'images/products/') ? 'product-photo' : '' }}" src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">@else<img class="fish-art" src="{{ asset('images/fish-skeleton.jpeg') }}" alt="{{ $product->name }}" loading="lazy">@endif
        <span class="stock-pill">Stok {{ $product->stock }}</span>
    </a>
    <div class="product-body">
        @if($product->category)<span class="category-pill">{{ $product->category->name }}</span>@endif
        <a href="{{ route('shop.show', $product) }}" class="product-name" style="display:block">{{ $product->name }}</a>
        <div class="product-meta">{{ $product->size_cm ? $product->size_cm.' cm · ' : '' }}{{ $product->aggressiveness_label }} · DOA</div>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            <form method="POST" action="{{ route('cart.add', $product) }}">@csrf<input type="hidden" name="quantity" value="1"><button class="btn btn-light" title="Tambah ke keranjang" style="padding:8px 10px">＋</button></form>
        </div>
    </div>
</article>
