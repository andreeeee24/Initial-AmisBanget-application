@extends('layouts.app')
@section('title', 'Produk ikan')
@section('page-title', 'Manajemen produk')
@section('content')
    <div style="display:flex;justify-content:space-between;align-items:end;gap:15px;margin-bottom:22px"><div><div class="eyebrow">KATALOG TOKO</div><h1 class="page-heading">Produk ikan</h1><p class="muted">Kelola produk, harga, stok, dan spesifikasi ikan.</p></div><a href="{{ route('admin.products.create') }}" class="btn">＋ Tambah produk</a></div>
    <div class="card table-wrap"><table class="data-table"><thead><tr><th>Nama ikan</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Ukuran</th><th>Aksi</th></tr></thead><tbody>
    @forelse($products as $product)<tr><td><strong>{{ $product->name }}</strong><div class="muted">Agresivitas {{ strtolower($product->aggressiveness_label) }}</div></td><td>{{ $product->category->name }}</td><td>Rp {{ number_format($product->price,0,',','.') }}</td><td><span class="status {{ $product->stock ? 'green' : 'red' }}">{{ $product->stock }} ekor</span></td><td>{{ $product->size_cm ?? '—' }} cm</td><td><div style="display:flex;gap:6px"><a class="btn btn-light" style="padding:7px 10px" href="{{ route('admin.products.edit',$product) }}">Edit</a><form method="POST" action="{{ route('admin.products.delete',$product) }}" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">@csrf @method('DELETE')<button class="btn btn-danger" style="padding:7px 10px">Hapus</button></form></div></td></tr>
    @empty<tr><td colspan="6" style="text-align:center;padding:35px">Belum ada produk. <a class="link" href="{{ route('admin.products.create') }}">Tambah produk pertama</a></td></tr>@endforelse
    </tbody></table></div><div class="pagination">{{ $products->links() }}</div>
@endsection
