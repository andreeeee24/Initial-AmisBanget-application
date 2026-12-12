@extends('layouts.app')
@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran pesanan')
@section('content')
    <div class="eyebrow">LANGKAH 2 DARI 2</div>
    <h1 class="page-heading">Pembayaran</h1>
    <p class="muted" style="margin-bottom:23px">Transfer sesuai total pesanan, lalu unggah bukti pembayaran.</p>
    <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data" style="display:grid;grid-template-columns:minmax(0,1.3fr) minmax(270px,.8fr);gap:20px;align-items:start">
        @csrf
        <div class="card" style="padding:23px">
            <h3 style="margin:0 0 16px">Rekening tujuan</h3>
            @if($setting->bank_name && $setting->account_number && $setting->account_holder)
                <div class="bank-details">
                    <div class="muted">Bank</div><strong>{{ $setting->bank_name }}</strong>
                    <div class="muted" style="margin-top:12px">Nomor rekening</div><strong class="account-number">{{ $setting->account_number }}</strong>
                    <div class="muted" style="margin-top:12px">Nama pemilik rekening</div><strong>{{ $setting->account_holder }}</strong>
                </div>
            @else
                <div class="alert alert-error">Informasi rekening belum diatur. Silakan hubungi admin sebelum menyelesaikan pembayaran.</div>
            @endif
            <div class="form-group" style="margin:20px 0 0">
                <label class="field-label" for="payment_proof">Unggah bukti transfer</label>
                <input class="field" id="payment_proof" type="file" name="payment_proof" accept="image/*" required>
                <small class="muted">Format JPG/PNG/WebP, maksimal 5 MB.</small>
            </div>
            <a class="link" style="display:inline-block;margin-top:18px" href="{{ route('checkout') }}">← Kembali ke pengiriman</a>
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
                <strong>Total transfer</strong>
                <strong style="color:var(--moss-dark)">Rp {{ number_format($items->sum(fn ($item) => $item->product->price * $item->quantity), 0, ',', '.') }}</strong>
            </div>
            <button class="btn" type="submit" @disabled(!($setting->bank_name && $setting->account_number && $setting->account_holder)) style="width:100%;margin-top:18px">Kirim pesanan & bukti →</button>
        </div>
    </form>
@endsection
