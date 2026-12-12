@extends('layouts.app')
@section('title', $product->name)
@section('page-title', 'Detail ikan')
@section('content')
    <a href="{{ route('shop.index') }}" class="muted">← Kembali ke katalog</a>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:20px;align-items:start">
        <div class="card product-image" style="height:440px;border-radius:20px">
            @if($product->image)<img class="{{ str_starts_with($product->image, 'images/products/') ? 'product-photo' : '' }}" src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<img class="fish-art" style="width:78%;max-width:450px" src="{{ asset('images/fish-skeleton.jpeg') }}" alt="{{ $product->name }}">@endif
            <span class="stock-pill">Stok {{ $product->stock }} ekor</span>
        </div>
        <div><span class="category-pill">{{ $product->category->name }}</span><h1 class="page-heading" style="margin-top:13px">{{ $product->name }}</h1><div class="product-price" style="font-size:26px;margin:16px 0">Rp {{ number_format($product->price, 0, ',', '.') }}</div><p class="muted" style="line-height:1.8">{{ $product->description }}</p>
            <div class="card" style="padding:18px;margin:21px 0"><div class="eyebrow">SPESIFIKASI IKAN</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px">
                <div><div class="muted">Ukuran saat ini</div><strong>{{ $product->size_cm ?? '—' }} cm</strong></div><div><div class="muted">Jenis pakan</div><strong>{{ $product->food ?? 'Bervariasi' }}</strong></div>
                <div><div class="muted">Agresivitas</div><strong>{{ $product->aggressiveness_label }}</strong></div><div><div class="muted">Garansi DOA</div><strong>{{ $product->doa_policy ? 'Tersedia' : 'Hubungi kami' }}</strong></div>
            </div></div>
            @if($product->doa_policy)<div class="side-note" style="margin-bottom:20px"><strong>Garansi pengiriman hidup</strong><br>{{ $product->doa_policy }}</div>@endif
            <form method="POST" action="{{ route('cart.add', $product) }}" style="display:flex;gap:10px;align-items:end">@csrf<div class="form-group" style="margin:0;max-width:100px"><label class="field-label" for="quantity">Jumlah</label><input class="field" id="quantity" type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1"></div><button class="btn" type="submit" style="padding:12px 20px">＋ Tambah ke keranjang</button></form>
        </div>
    </div>
@endsection
