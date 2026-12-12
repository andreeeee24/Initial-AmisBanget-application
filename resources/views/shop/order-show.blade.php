@extends('layouts.app')
@section('title', 'Detail pesanan')
@section('page-title', 'Detail pesanan')
@section('content')
    <a href="{{ route('orders.index') }}" class="muted">← Kembali ke pesanan</a>
    <div style="display:flex;justify-content:space-between;align-items:start;gap:12px;margin:18px 0">
        <div><div class="eyebrow">PESANAN {{ $order->order_number }}</div><h1 class="page-heading">{{ $order->created_at->format('d F Y') }}</h1></div>
        <div style="display:grid;gap:7px;justify-items:end">
            <span class="status {{ $order->status === 'terkirim' ? 'green' : ($order->status === 'dibatalkan' ? 'red' : '') }}">Pengiriman: {{ ['menunggu_pengiriman' => 'Menunggu pengiriman', 'terkirim' => 'Terkirim', 'dibatalkan' => 'Dibatalkan'][$order->status] ?? $order->status }}</span>
            <span class="status {{ $order->payment_status === 'berhasil' ? 'green' : ($order->payment_status === 'ditolak' ? 'red' : '') }}">Pembayaran: {{ ['menunggu_pembayaran' => 'Menunggu pembayaran', 'berhasil' => 'Berhasil', 'ditolak' => 'Ditolak'][$order->payment_status] ?? $order->payment_status }}</span>
        </div>
    </div>
    <div style="display:grid;grid-template-columns:minmax(0,1.4fr) minmax(260px,.8fr);gap:20px;align-items:start">
        <div class="card table-wrap">
            <table class="data-table"><thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th></tr></thead><tbody>
                @foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>Rp {{ number_format($item->price, 0, ',', '.') }}</td></tr>@endforeach
            </tbody></table>
            <div style="padding:18px;border-top:1px solid var(--line)">
                <strong>Penerima: {{ $order->recipient_name ?: $order->user->name }}</strong>
                <p class="muted" style="line-height:1.7">{{ $order->shipping_address }}<br>{{ $order->phone }} · {{ $order->courier }}</p>
            </div>
        </div>
        <div class="card" style="padding:20px">
            <h3 style="margin-top:0">Pembayaran</h3>
            <div style="display:flex;justify-content:space-between"><span class="muted">Total</span><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
            @if($order->payment_proof)<a class="link" style="display:block;margin:15px 0" target="_blank" rel="noopener" href="{{ $order->payment_proof_url }}">Lihat bukti yang dikirim ↗</a>@endif
            <p class="muted" style="line-height:1.6;margin-bottom:0">Status pembayaran akan diperbarui admin setelah bukti transfer diperiksa.</p>
        </div>
    </div>
@endsection
