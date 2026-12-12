@extends('layouts.app')
@section('title', 'Beranda')
@section('page-title', 'Katalog ikan')
@section('content')
    <div class="hero">
        <div class="hero-copy"><span class="category-pill" style="background:#fff">KOLEKSI PILIHAN 2026</span><h1 class="hero-title">Beda kelas,<br>beda buas.</h1><p>Kurasi ikan predator sehat dengan karakter kuat, terawat optimal, dan siap dikirim aman langsung ke aquariummu.</p><a href="#produk" class="btn" style="margin-top:8px">Cek racun terbaru <span>→</span></a></div>
        <div class="hero-art"><img class="hero-fish" src="{{ asset('images/fish-skeleton.jpeg') }}" alt=""></div>
    </div>
    <div style="display:flex;align-items:end;justify-content:space-between;gap:15px;margin:32px 0 16px" id="koleksi"><div><div class="eyebrow">PILIHAN AQUARIST</div><h2 style="font-size:22px;margin:5px 0;font-weight:750">Favorit minggu ini</h2></div><a class="link" href="#produk" style="font-size:12px">Lihat semua ikan →</a></div>
    @if($featured->isNotEmpty())<div class="product-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:33px">@foreach($featured as $product)@include('components.product-card')@endforeach</div>@endif
    <div id="produk" style="display:flex;align-items:end;justify-content:space-between;gap:15px;margin:32px 0 15px"><div><div class="eyebrow">KOLEKSI KAMI</div><h2 style="font-size:22px;margin:5px 0;font-weight:750">Temukan ikanmu</h2></div><span class="muted">{{ $products->total() }} ikan tersedia</span></div>
    <form method="GET" action="{{ route('shop.index') }}" class="card" style="padding:14px;margin-bottom:19px">
        <div class="filter-row">
            <input class="field" style="flex:1;min-width:190px" type="search" name="q" value="{{ request('q') }}" placeholder="⌕  Cari nama ikan...">
            <select class="field" style="width:auto;min-width:150px" name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach</select>
            <select class="field" style="width:auto;min-width:130px" name="size"><option value="">Semua ukuran</option><option value="small" @selected(request('size')==='small')>Di bawah 15 cm</option><option value="medium" @selected(request('size')==='medium')>15–25 cm</option><option value="large" @selected(request('size')==='large')>Di atas 25 cm</option></select>
            <button class="btn" type="submit">Terapkan filter</button>
            @if(request()->hasAny(['q','category','size']))<a class="btn btn-ghost" href="{{ route('shop.index') }}">Reset</a>@endif
        </div>
    </form>
    @if($products->isNotEmpty())<div class="product-grid">@foreach($products as $product)@include('components.product-card')@endforeach</div><div class="pagination">{{ $products->links() }}</div>
    @else<div class="card" style="padding:42px;text-align:center"><div style="font-size:35px">🐟</div><h3>Belum ada ikan yang cocok</h3><p class="muted">Coba kata kunci atau filter lainnya.</p><a href="{{ route('shop.index') }}" class="btn btn-light">Lihat semua ikan</a></div>@endif
@endsection
