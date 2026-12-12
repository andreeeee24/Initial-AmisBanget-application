@extends('layouts.app')
@section('title', 'Pengaturan pembayaran')
@section('page-title', 'Pengaturan pembayaran')
@section('content')
    <div class="eyebrow">PENGATURAN TOKO</div>
    <h1 class="page-heading">Rekening pembayaran</h1>
    <p class="muted" style="margin-bottom:22px">Informasi ini akan ditampilkan kepada pelanggan pada langkah pembayaran checkout.</p>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="card" style="max-width:680px;padding:24px">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="field-label" for="bank_name">Nama bank</label>
            <input class="field" id="bank_name" name="bank_name" value="{{ old('bank_name', $setting->bank_name) }}" placeholder="Contoh: BCA" required>
        </div>
        <div class="form-group">
            <label class="field-label" for="account_number">Nomor rekening</label>
            <input class="field" id="account_number" name="account_number" value="{{ old('account_number', $setting->account_number) }}" required>
        </div>
        <div class="form-group">
            <label class="field-label" for="account_holder">Nama pemilik rekening</label>
            <input class="field" id="account_holder" name="account_holder" value="{{ old('account_holder', $setting->account_holder) }}" required>
        </div>
        <button class="btn" type="submit">Simpan informasi rekening</button>
    </form>
@endsection
