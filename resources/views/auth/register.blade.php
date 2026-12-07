<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Buat Akun - Ginesia</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="{{ asset('css/ginesia.css') }}"></head>
<body style="display:block"><div class="auth">
<section class="hero"><svg class="arcs" viewBox="0 0 200 200" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round"><path d="M10 70a110 110 0 01180 0M35 100a72 72 0 01130 0M62 130a36 36 0 0176 0"/><circle cx="100" cy="160" r="5" fill="#fff"/></svg>
<div class="nm"><span class="logo"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M2.5 9a14 14 0 0119 0M6 12.8a9 9 0 0112 0M9.4 16.4a4 4 0 015.2 0"/><circle cx="12" cy="20" r="1.2" fill="currentColor"/></svg></span>Ginesia</div>
<div style="position:relative"><h1>Satu akun untuk semua urusan Wi-Fi Anda.</h1><p>Buat akun pelanggan, lalu lengkapi pendaftaran pemasangan Wi-Fi.</p>
<ul><li><i>✓</i>Isi data sekali, pantau statusnya kapan saja</li><li><i>✓</i>Bayar tagihan lewat satu tautan</li></ul></div>
<small>PT Giga Network Indonesia · Cianjur</small></section>
<section class="formside"><div class="fbox"><h2>Buat Akun</h2><p>Akun ini untuk pelanggan baru.</p>
@foreach($errors->all() as $e)<div class="alert">{{ $e }}</div>@endforeach
<form method="post">@csrf<label>Nama lengkap</label><input name="name" value="{{ old('name') }}"><label>Surel</label><input type="email" name="email" value="{{ old('email') }}">
<label>Kata sandi (minimal 8 karakter)</label><input type="password" name="password"><label>Ulangi kata sandi</label><input type="password" name="password_confirmation"><button class="btn">Buat akun</button></form>
<p style="margin-top:20px;color:var(--mut);font-size:14px">Sudah punya akun? <a href="/masuk"><b>Masuk</b></a></p></div></section></div></body></html>
