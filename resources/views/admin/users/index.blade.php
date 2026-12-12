@extends('layouts.app')
@section('title', 'Roles & pengguna')
@section('page-title', 'Roles & pengguna')
@section('content')
    <div class="eyebrow">AKSES AKUN</div>
    <h1 class="page-heading">Roles & pengguna</h1>
    <p class="muted" style="margin-bottom:22px">Pantau akun terdaftar dan peran akses yang dimiliki.</p>
    <div class="stat-grid" style="grid-template-columns:repeat(2,minmax(0,1fr));max-width:620px">
        <div class="card stat-card">
            <div class="stat-top"><span>Role Admin</span><span class="stat-icon">♙</span></div>
            <div class="stat-value">{{ $roleCounts['admin'] ?? 0 }}</div>
            <div class="muted" style="font-size:10px;margin-top:5px">Akses pengelolaan toko</div>
        </div>
        <div class="card stat-card">
            <div class="stat-top"><span>Role Customer</span><span class="stat-icon">♙</span></div>
            <div class="stat-value">{{ $roleCounts['customer'] ?? 0 }}</div>
            <div class="muted" style="font-size:10px;margin-top:5px">Akun pelanggan terdaftar</div>
        </div>
    </div>
    <div class="alert alert-success">Akun baru yang mendaftar otomatis mendapat role Customer. Akses Admin hanya untuk akun admin yang sudah ditetapkan.</div>
    <div class="card table-wrap">
        <table class="data-table">
            <thead><tr><th>Nama akun</th><th>Email</th><th>Nomor HP</th><th>Role</th><th>Terdaftar</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong>@if($user->nickname)<div class="muted">Panggilan: {{ $user->nickname }}</div>@endif</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->no_hp ?: '—' }}</td>
                        <td><span class="status {{ $user->role === 'admin' ? 'green' : '' }}">{{ $user->role === 'admin' ? 'Admin' : 'Customer' }}</span></td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;padding:35px">Belum ada akun terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $users->links() }}</div>
@endsection
