@extends('layouts.app')
@section('title', 'Atur pengiriman')
@section('page-title', 'Checkout pesanan')
@section('content')
    <div class="eyebrow">LANGKAH 1 DARI 2</div>
    <h1 class="page-heading">Atur pengirimanmu</h1>
    <p class="muted" style="margin-bottom:23px">Data terisi dari profil dan masih bisa kamu ubah khusus untuk pesanan ini.</p>
    <form method="POST" action="{{ route('checkout.payment') }}" style="display:grid;grid-template-columns:minmax(0,1.5fr) minmax(270px,.8fr);gap:20px;align-items:start">
        @csrf
        <div class="card" style="padding:23px">
            <h3 style="margin:0 0 20px">Informasi penerima</h3>
            <div class="form-group">
                <label class="field-label" for="recipient_name">Nama penerima</label>
                <input class="field" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->nickname ?: auth()->user()->name) }}" autocomplete="name" required>
            </div>
            <div class="form-group">
                <label class="field-label" for="shipping_address">Alamat lengkap</label>
                <textarea class="field" id="shipping_address" name="shipping_address" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos">{{ old('shipping_address', auth()->user()->alamat) }}</textarea>
            </div>
            <div class="form-group">
                <label class="field-label" for="phone">Nomor telepon penerima</label>
                <input class="field" id="phone" name="phone" value="{{ old('phone', auth()->user()->no_hp) }}" autocomplete="tel" required placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group" style="margin-bottom:0">
                <label class="field-label" for="courier">Kurir ikan hidup</label>
                <select class="field" id="courier" name="courier" required>
                    <option value="">Pilih kurir pengiriman</option>
                    @foreach(['Ojek Online Instan', 'Kargo Kereta / Travel', 'Ekspedisi Reguler'] as $courier)
                        <option value="{{ $courier }}" @selected(old('courier') === $courier)>{{ $courier }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="card" style="padding:21px">
            <h3 style="margin-top:0">Ringkasan pesanan</h3>
            @foreach($items as $item)
                <div style="display:flex;justify-content:space-between;gap:12px;margin:13px 0;font-size:12px">
                    <span>{{ $item->product->name }} <span class="muted">× {{ $item->quantity }}</span></span>
                    <strong>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</strong>
                </div>
            @endforeach
            <div style="border-top:1px solid var(--line);padding-top:15px;margin-top:18px;display:flex;justify-content:space-between">
                <strong>Total pembayaran</strong>
                <strong style="color:var(--moss-dark)">Rp {{ number_format($items->sum(fn ($item) => $item->product->price * $item->quantity), 0, ',', '.') }}</strong>
            </div>
            <div class="alert alert-success" style="margin:18px 0 0;font-size:11px">Stok akan diamankan setelah pesanan dan bukti pembayaran dikirim.</div>
            <button class="btn" type="submit" style="width:100%;margin-top:14px">Lanjut ke pembayaran →</button>
        </div>
    </form>
@endsection
