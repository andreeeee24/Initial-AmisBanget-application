<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php($isAdmin = auth()->user()->role === 'admin')
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ $isAdmin ? route('admin.dashboard') : route('shop.index') }}">
            <img class="brand-mark" src="{{ asset('images/fish-skeleton.jpeg') }}" alt=""><span>AmisBanget</span>
        </a>
        <div class="nav-caption">Menu utama</div>
        @if($isAdmin)
            <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span class="side-icon">◫</span> Dashboard</a>
            <a class="side-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products') }}"><span class="side-icon">◉</span> Produk ikan</a>
            <a class="side-link {{ request()->routeIs('admin.categories') ? 'active' : '' }}" href="{{ route('admin.categories') }}"><span class="side-icon">◈</span> Kategori</a>
            <a class="side-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}" href="{{ route('admin.orders') }}"><span class="side-icon">▤</span> Pesanan</a>
            <a class="side-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><span class="side-icon">⚙</span> Rekening pembayaran</a>
            <a class="side-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}"><span class="side-icon">♙</span> Roles & pengguna</a>
        @else
            <a class="side-link {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}"><span class="side-icon">◫</span> Jelajahi ikan</a>
            <a class="side-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}"><span class="side-icon">▢</span> Keranjang</a>
            <a class="side-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}"><span class="side-icon">▤</span> Pesanan saya</a>
        @endif
        @unless($isAdmin)
            <div class="nav-caption">Bantuan</div>
            <a class="side-link" href="https://wa.me/62895360171093"><span class="side-icon">♡</span> Hubungi kami</a>
        @endunless
        <div class="sidebar-bottom">
            <div class="side-note"><strong>Rawat dengan percaya diri</strong><br>Setiap ikan kami dikirim dengan perhatian khusus.</div>
        </div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <div class="topbar-title">@yield('page-title', config('app.name'))</div>
            <div class="topbar-actions">
                @unless($isAdmin)
                    <a href="{{ route('cart.index') }}" class="btn btn-ghost" style="padding:8px 10px">▢ <span class="hidden sm:inline">Keranjang</span><span style="background:#edf1e8;padding:2px 6px;border-radius:20px">{{ auth()->user()->cartItems()->sum('quantity') }}</span></a>
                @endunless
                <details class="profile-menu">
                    <summary class="profile-trigger" aria-label="Buka menu profil">
                        <span class="avatar">{{ strtoupper(substr(auth()->user()->nickname ?: auth()->user()->name, 0, 1)) }}</span>
                        <span class="profile-trigger-name">{{ auth()->user()->nickname ?: auth()->user()->name }}</span>
                        <span aria-hidden="true">⌄</span>
                    </summary>
                    <div class="profile-popover">
                        <div class="profile-popover-name">{{ auth()->user()->name }}</div>
                        <div class="muted">{{ auth()->user()->email }}</div>
                        <a class="profile-menu-link" href="{{ route('profile.edit') }}">Edit profil</a>
                        <form method="POST" action="{{ route('logout') }}" data-single-submit>@csrf<button class="profile-menu-link profile-logout" type="submit" data-pending-label="Keluar...">Keluar</button></form>
                    </div>
                </details>
            </div>
        </header>
        <section class="content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
            @yield('content')
        </section>
    </main>
</div>
<nav class="mobile-nav">
    @if($isAdmin)
        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>◫</span>Ringkasan</a>
        <a class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products') }}"><span>◉</span>Produk</a>
        <a class="{{ request()->routeIs('admin.categories') ? 'active' : '' }}" href="{{ route('admin.categories') }}"><span>◈</span>Kategori</a>
        <a class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}" href="{{ route('admin.orders') }}"><span>▤</span>Pesanan</a>
        <a class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><span>⚙</span>Rekening</a>
        <a class="{{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}"><span>♙</span>Users</a>
    @else
        <a class="{{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}"><span>⌂</span>Beranda</a>
        <a class="{{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}"><span>▢</span>Keranjang</a>
        <a class="{{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}"><span>▤</span>Pesanan</a>
        <a href="https://wa.me/62895360171093"><span>♡</span>WhatsApp</a>
    @endif

</nav>
</body>
</html>
