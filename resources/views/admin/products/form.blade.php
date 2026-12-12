@extends('layouts.app')
@section('title', $product->exists ? 'Edit produk' : 'Tambah produk')
@section('page-title', 'Manajemen produk')
@section('content')
    <a href="{{ route('admin.products') }}" class="muted">← Kembali ke produk</a><div class="eyebrow" style="margin-top:19px">{{ $product->exists ? 'PERBARUI KATALOG' : 'KATALOG BARU' }}</div><h1 class="page-heading">{{ $product->exists ? 'Edit produk ikan' : 'Tambah produk baru' }}</h1><p class="muted" style="margin-bottom:20px">Lengkapi detail agar pelanggan mendapat informasi yang tepat.</p>
    <form method="POST" action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}" enctype="multipart/form-data" class="card" style="padding:24px">@csrf @if($product->exists)@method('PUT')@endif
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 18px">
            <div class="form-group"><label class="field-label" for="name">Nama ikan</label><input class="field" id="name" name="name" value="{{ old('name',$product->name) }}" required></div>
            <div class="form-group"><label class="field-label" for="category_id">Kategori</label><select class="field" id="category_id" name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$product->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="form-group"><label class="field-label" for="price">Harga (Rupiah)</label><input class="field" id="price" type="number" min="1000" name="price" value="{{ old('price',$product->price) }}" required></div>
            <div class="form-group"><label class="field-label" for="stock">Stok tersedia</label><input class="field" id="stock" type="number" min="0" name="stock" value="{{ old('stock',$product->stock ?? 0) }}" required></div>
            <div class="form-group"><label class="field-label" for="size_cm">Ukuran saat ini (cm)</label><input class="field" id="size_cm" type="number" step=".1" min="0" name="size_cm" value="{{ old('size_cm',$product->size_cm) }}"></div>
            <div class="form-group"><label class="field-label" for="food">Jenis pakan</label><input class="field" id="food" name="food" value="{{ old('food',$product->food) }}" placeholder="Udang, jangkrik, pelet..."></div>
            <div class="form-group"><label class="field-label" for="aggressiveness">Tingkat agresivitas</label><select class="field" name="aggressiveness" id="aggressiveness">@foreach(['low'=>'Rendah','medium'=>'Sedang','high'=>'Tinggi'] as $value=>$label)<option value="{{ $value }}" @selected(old('aggressiveness',$product->aggressiveness ?? 'medium')===$value)>{{ $label }}</option>@endforeach</select></div>
            <div class="form-group"><label class="field-label" for="image">Foto ikan <span class="muted">(maks. 5 MB)</span></label><input class="field" id="image" type="file" name="image" accept="image/*">@if($product->image)<small class="muted">Foto saat ini: {{ basename($product->image) }}</small>@endif</div>
        </div>
        <div class="form-group"><label class="field-label" for="description">Deskripsi detail</label><textarea class="field" id="description" name="description" required>{{ old('description',$product->description) }}</textarea></div>
        <div class="form-group"><label class="field-label" for="doa_policy">Syarat garansi kematian saat pengiriman (DOA)</label><textarea class="field" id="doa_policy" name="doa_policy" placeholder="Jelaskan syarat klaim dan batas waktu...">{{ old('doa_policy',$product->doa_policy) }}</textarea></div>
        <label style="display:flex;gap:9px;align-items:center;font-size:12px;color:#596252;margin-bottom:20px"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$product->is_featured))> Tampilkan sebagai pilihan favorit di halaman utama</label>
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        <div style="display:flex;gap:9px;justify-content:end"><a href="{{ route('admin.products') }}" class="btn btn-ghost">Batal</a><button type="submit" class="btn">{{ $product->exists ? 'Simpan perubahan' : 'Simpan produk' }}</button></div>
    </form>
@endsection
