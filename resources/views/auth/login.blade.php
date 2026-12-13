<!DOCTYPE html>
<html lang="id"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · AmisBanget</title><link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head><body>
<main class="auth-page"><div class="auth-card">
    <section class="auth-visual">
        <a class="brand" href="{{ route('login') }}"><img class="brand-mark" src="{{ asset('images/fish-skeleton.jpeg') }}" alt=""><span>AmisBanget</span></a>
        <div class="auth-caption" style="margin-top:16px">KURASI IKAN PREDATOR TERBAIK</div>
        <img class="auth-fish" src="{{ asset('images/fish-skeleton.jpeg') }}" alt="">
        <div class="auth-feature"><span class="category-pill" style="background:#fff">Ujian dompet</span><h2>Insting liar nggak pernah bohong.</h2><p class="muted" style="max-width:330px;line-height:1.7">Di balik kaca yang bening, ada insting liar yang tak pernah jinak.</p></div>
    </section>
    <section class="auth-form">
        <div class="eyebrow">SELAMAT DATANG KEMBALI</div><h1>Masuk ke akunmu</h1><p class="muted">Lanjutkan petualangan bersama ikan predator pilihan.</p>
        @if(request()->query('session') === 'expired')<div class="alert alert-error" role="alert">Sesi formulir telah kedaluwarsa. Silakan masuk kembali.</div>@endif
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login.store') }}" data-single-submit>@csrf
            <div class="form-group"><label class="field-label" for="email">Alamat email</label><input class="field" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus></div>
            <div class="form-group"><label class="field-label" for="password">Kata sandi</label><input class="field" id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required></div>
            <label style="display:flex;align-items:center;gap:8px;color:#788071;font-size:12px;margin:0 0 22px"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
            <button class="btn" type="submit" data-pending-label="Memproses..." style="width:100%;padding:13px">Masuk ke akun <span>→</span></button>
        </form>
        <p class="muted" style="text-align:center;margin-top:22px">Belum punya akun? <a class="link" href="{{ route('register') }}">Daftar sekarang</a></p>
        <p style="font-size:10px;color:#9da398;text-align:center;margin-top:37px">Demo admin: admin@predatorfish.com · password</p>
    </section>
</div></main>
</body></html>
