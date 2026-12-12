@extends('layouts.app')
@section('title', 'Keranjang')
@section('page-title', 'Keranjang belanja')
@section('content')
    <div class="eyebrow">PILIHANMU</div><h1 class="page-heading">Keranjang belanja</h1><p class="muted" style="margin-bottom:24px">Pastikan pilihan ikanmu sudah sesuai sebelum melanjutkan.</p>
    @if($items->isEmpty())<div class="card" style="padding:45px;text-align:center"><div style="font-size:42px">🧺</div><h2>Keranjangmu masih kosong</h2><p class="muted">Yuk, temukan ikan predator favoritmu.</p><a href="{{ route('shop.index') }}" class="btn">Jelajahi ikan</a></div>
    @else
    <div style="display:grid;grid-template-columns:minmax(0,1.7fr) minmax(260px,.8fr);gap:20px;align-items:start">
        <div class="card table-wrap"><table class="data-table"><thead><tr><th>Ikan pilihan</th><th>Harga</th><th>Jumlah</th><th>Total</th><th></th></tr></thead><tbody>
        @foreach($items as $item)<tr><td><strong>{{ $item->product->name }}</strong><div class="muted">{{ $item->product->size_cm }} cm</div></td><td>Rp {{ number_format($item->product->price,0,',','.') }}</td><td><form method="POST" action="{{ route('cart.update',$item) }}" class="quantity-control">@csrf @method('PATCH')<button class="quantity-button" type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}" aria-label="Kurangi jumlah {{ $item->product->name }}" @disabled($item->quantity <= 1)>−</button><span class="quantity-value">{{ $item->quantity }}</span><button class="quantity-button" type="submit" name="quantity" value="{{ min($item->product->stock, $item->quantity + 1) }}" aria-label="Tambah jumlah {{ $item->product->name }}" @disabled($item->quantity >= $item->product->stock)>+</button></form></td><td><strong>Rp {{ number_format($item->product->price*$item->quantity,0,',','.') }}</strong></td><td><form method="POST" action="{{ route('cart.remove',$item) }}">@csrf @method('DELETE')<button class="btn btn-danger" style="padding:7px 9px">×</button></form></td></tr>@endforeach
        </tbody></table></div>
        <div class="card" style="padding:21px"><div class="eyebrow">RINGKASAN</div><h3 style="margin:9px 0 18px">Total belanja</h3><div style="display:flex;justify-content:space-between;border-top:1px solid var(--line);padding:16px 0"><span class="muted">Subtotal ({{ $items->sum('quantity') }} ikan)</span><strong>Rp {{ number_format($items->sum(fn($item)=>$item->product->price*$item->quantity),0,',','.') }}</strong></div><p class="muted" style="font-size:11px">Ongkos kirim akan dikonfirmasi sesuai pilihan kurir.</p><a href="{{ route('checkout') }}" class="btn" style="width:100%;margin-top:11px">Lanjut checkout →</a></div>
    </div>
    @endif
@endsection
