@extends('layouts.app')
@section('title', 'Kategori')
@section('page-title', 'Kategori ikan')
@section('content')
    <div class="eyebrow">PENGELOMPOKAN PRODUK</div><h1 class="page-heading">Kategori ikan</h1><p class="muted" style="margin-bottom:22px">Kelola koleksi agar pelanggan mudah menemukan ikan.</p>
    <div style="display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.3fr);gap:20px;align-items:start">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="card" style="padding:20px">@csrf<h3 style="margin:0 0 17px">Tambah kategori</h3><div class="form-group"><label class="field-label" for="name">Nama kategori</label><input class="field" id="name" name="name" required placeholder="Contoh: Channa"></div><div class="form-group"><label class="field-label" for="description">Deskripsi singkat</label><textarea class="field" id="description" name="description"></textarea></div><button class="btn" type="submit">＋ Tambah kategori</button></form>
        <div style="display:grid;gap:12px">
        @forelse($categories as $category)<div class="card" style="padding:17px">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:11px"><div><strong>{{ $category->name }}</strong><span class="status green" style="margin-left:8px">{{ $category->products_count }} produk</span></div>
                <form method="POST" action="{{ route('admin.categories.delete',$category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-danger" style="padding:7px 9px">Hapus</button></form>
            </div>
            <form method="POST" action="{{ route('admin.categories.update',$category) }}" style="display:grid;grid-template-columns:1fr 1.4fr auto;gap:8px;align-items:center">@csrf @method('PUT')<input class="field" name="name" value="{{ $category->name }}" required><input class="field" name="description" value="{{ $category->description }}"><button class="btn btn-light" style="padding:9px 10px">Simpan</button></form>
        </div>@empty<div class="card" style="padding:25px">Belum ada kategori.</div>@endforelse
        </div>
    </div>
@endsection
