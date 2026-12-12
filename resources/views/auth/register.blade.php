<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar · AmisBanget</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body><main class="auth-page"><div class="auth-card">
    <section class="auth-visual"><a class="brand" href="{{ route('login') }}"><img class="brand-mark" src="{{ asset('images/fish-skeleton.jpeg') }}" alt=""><span>AmisBanget</span></a><div class="auth-caption" style="margin-top:16px">KOMUNITAS PECINTA PREDATOR</div><img class="auth-fish" src="{{ asset('images/fish-skeleton.jpeg') }}" alt=""><div class="auth-feature"><span class="category-pill" style="background:#fff">Ujian dompet</span><h2>Insting liar nggak pernah bohong.</h2><p class="muted">Di balik kaca yang bening, ada insting liar yang tak pernah jinak.</p></div></section>
    <section class="auth-form"><div class="eyebrow">GABUNG BERSAMA KAMI</div><h1>Buat akun baru</h1><p class="muted">Daftar gratis untuk mulai menemukan ikan favoritmu.</p>
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('register.store') }}">@csrf
            <div class="form-group"><label class="field-label" for="name">Nama lengkap</label><input class="field" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama kamu"></div>
            <div class="form-group"><label class="field-label" for="email">Alamat email</label><input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com"></div>
            <div class="form-group"><label class="field-label" for="no_hp">Nomor WhatsApp <span class="muted">(opsional)</span></label><input class="field" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"></div>
            <div class="form-group"><label class="field-label" for="password">Kata sandi</label><input class="field" id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter"></div>
            <div class="form-group"><label class="field-label" for="password_confirmation">Ulangi kata sandi</label><input class="field" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ketik ulang kata sandi"></div>
            <button class="btn" type="submit" style="width:100%;padding:13px">Buat akun <span>→</span></button>
        </form>
        <p class="muted" style="text-align:center;margin-top:22px">Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk</a></p>
    </section>
</div></main></body></html>
