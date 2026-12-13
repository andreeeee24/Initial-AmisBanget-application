@extends('layouts.app')
@section('title', 'Profil akun')
@section('page-title', 'Profil akun')
@section('content')
    <div class="eyebrow">PENGATURAN AKUN</div>
    <h1 class="page-heading">Edit profil</h1>
    <p class="muted" style="margin-bottom:22px">Informasi ini membantu mengisi detail pengiriman secara otomatis saat checkout.</p>
    <form method="POST" action="{{ route('profile.update') }}" class="card" style="max-width:720px;padding:24px">
        @csrf @method('PATCH')
        <div class="form-group">
            <label class="field-label" for="name">Nama lengkap</label>
            <input class="field" id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
        </div>
        <div class="form-group">
            <label class="field-label" for="nickname">Nama panggilan</label>
            <input class="field" id="nickname" name="nickname" value="{{ old('nickname', $user->nickname) }}" autocomplete="nickname">
        </div>
        <div class="form-group">
            <label class="field-label" for="alamat">Alamat rumah</label>
            <textarea class="field" id="alamat" name="alamat" autocomplete="street-address">{{ old('alamat', $user->alamat) }}</textarea>
        </div>
        <div class="form-group">
            <label class="field-label" for="email">Email</label>
            <input class="field" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
        </div>
        <div class="form-group">
            <label class="field-label" for="no_hp">Nomor HP / WhatsApp</label>
            <input class="field" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" autocomplete="tel">
        </div>
        <button class="btn" type="submit">Simpan profil</button>
    </form>

    <form method="POST" action="{{ route('profile.password.update') }}" class="card" style="max-width:720px;padding:24px;margin-top:22px">
        @csrf @method('PATCH')
        <h2 style="margin-top:0">Ganti kata sandi</h2>
        <p class="muted">Gunakan kata sandi baru minimal 12 karakter.</p>
        <div class="form-group">
            <label class="field-label" for="current_password">Kata sandi saat ini</label>
            <input class="field" id="current_password" type="password" name="current_password" autocomplete="current-password" required>
        </div>
        <div class="form-group">
            <label class="field-label" for="password">Kata sandi baru</label>
            <input class="field" id="password" type="password" name="password" autocomplete="new-password" minlength="12" required>
        </div>
        <div class="form-group">
            <label class="field-label" for="password_confirmation">Konfirmasi kata sandi baru</label>
            <input class="field" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="12" required>
        </div>
        <button class="btn" type="submit">Perbarui kata sandi</button>
    </form>
@endsection
