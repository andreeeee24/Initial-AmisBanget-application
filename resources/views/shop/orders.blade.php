@extends('layouts.app')
@section('title', 'Pesanan saya')
@section('page-title', 'Pesanan saya')
@section('content')
    <div class="eyebrow">RIWAYAT TRANSAKSI</div><h1 class="page-heading">Pesanan saya</h1><p class="muted" style="margin-bottom:22px">Pantau proses pesanan dan perjalanan ikanmu.</p>
    <div class="card table-wrap"><table class="data-table"><thead><tr><th>Nomor pesanan</th><th>Tanggal</th><th>Kurir</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($orders as $order)<tr><td><strong>No. {{ $order->order_number }}</strong>@forelse($order->items as $item)<div class="muted">{{ $item->product_name }} × {{ $item->quantity }}</div>@empty<div class="muted">Detail produk tidak tersedia.</div>@endforelse</td><td>{{ $order->created_at->format('d M Y') }}</td><td>{{ $order->courier }}</td><td>Rp {{ number_format($order->total,0,',','.') }}</td><td><span class="status {{ $order->payment_status === 'berhasil' ? 'green' : ($order->payment_status === 'ditolak' ? 'red' : '') }}">{{ ['menunggu_pembayaran' => 'Menunggu pembayaran', 'berhasil' => 'Berhasil', 'ditolak' => 'Ditolak'][$order->payment_status] ?? $order->payment_status }}</span><div class="muted" style="margin-top:5px">Pengiriman: {{ ['menunggu_pengiriman' => 'Menunggu pengiriman', 'terkirim' => 'Terkirim', 'dibatalkan' => 'Dibatalkan'][$order->status] ?? $order->status }}</div></td><td><a class="link" href="{{ route('orders.show',$order) }}">Detail →</a></td></tr>@empty<tr><td colspan="6" style="text-align:center;padding:35px">Belum ada pesanan.</td></tr>@endforelse
    </tbody></table></div><div class="pagination">{{ $orders->links() }}</div>
@endsection
