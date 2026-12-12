@extends('layouts.app')
@section('title', 'Pesanan masuk')
@section('page-title', 'Manajemen pesanan')
@section('content')
    <div class="eyebrow">TRANSAKSI TOKO</div>
    <h1 class="page-heading">Pesanan masuk</h1>
    <p class="muted" style="margin-bottom:22px">Periksa bukti transfer, verifikasi pembayaran, lalu atur status pengiriman ke Menunggu pengiriman, Terkirim, atau Dibatalkan.</p>
    <div class="card table-wrap">
        <table class="data-table">
            <thead><tr><th>Pesanan / pelanggan</th><th>Tanggal & kurir</th><th>Total</th><th>Bukti bayar</th><th>Status pembayaran</th><th>Status pengiriman</th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>
                        <strong>No. {{ $order->order_number }}</strong>
                        @forelse($order->items as $item)<div class="muted">{{ $item->product_name }} × {{ $item->quantity }}</div>@empty<div class="muted">Detail produk tidak tersedia.</div>@endforelse
                        <div class="muted">{{ $order->recipient_name ?: $order->user->name }} · {{ $order->user->email }}</div>
                    </td>
                    <td>{{ $order->created_at->format('d M Y') }}<div class="muted">{{ $order->courier }}</div></td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td>@if($order->payment_proof)<a class="link" target="_blank" rel="noopener" href="{{ $order->payment_proof_url }}">Lihat bukti ↗</a>@else<span class="muted">Belum ada</span>@endif</td>
                    <td>
                        <span class="status {{ $order->payment_status === 'berhasil' ? 'green' : ($order->payment_status === 'ditolak' ? 'red' : '') }}">
                            {{ ['menunggu_pembayaran' => 'Menunggu pembayaran', 'berhasil' => 'Berhasil', 'ditolak' => 'Ditolak'][$order->payment_status] ?? $order->payment_status }}
                        </span>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" style="display:flex;gap:6px;min-width:220px;margin-top:8px">
                            @csrf @method('PATCH')
                            <select name="payment_status" class="field" style="padding:7px;font-size:11px">
                                @foreach(['menunggu_pembayaran' => 'Menunggu pembayaran', 'berhasil' => 'Berhasil', 'ditolak' => 'Ditolak'] as $value => $label)
                                    <option value="{{ $value }}" @selected($order->payment_status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-light" style="padding:7px 9px">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <span class="status {{ $order->status === 'terkirim' ? 'green' : ($order->status === 'dibatalkan' ? 'red' : '') }}">{{ ['menunggu_pengiriman' => 'Menunggu pengiriman', 'terkirim' => 'Terkirim', 'dibatalkan' => 'Dibatalkan'][$order->status] ?? $order->status }}</span>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" style="display:flex;gap:6px;min-width:210px;margin-top:8px">
                            @csrf @method('PATCH')
                            <select name="status" class="field" style="padding:7px;font-size:11px">
                                @foreach(['menunggu_pengiriman' => 'Menunggu pengiriman', 'terkirim' => 'Terkirim', 'dibatalkan' => 'Dibatalkan'] as $value => $label)
                                    <option value="{{ $value }}" @selected($order->status === $value) @disabled(!in_array($value, $order->adminStatusOptions(), true))>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-light" style="padding:7px 9px">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;padding:35px">Belum ada pesanan masuk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $orders->links() }}</div>
@endsection
