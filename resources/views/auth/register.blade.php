<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Buat Akun - Ginesia</title><style>body{font-family:Inter,sans-serif;background:#fff7f7;display:flex;justify-content:center;padding:60px}.f{background:#fff;padding:40px;width:360px;border-radius:16px}
input{width:100%;padding:10px;margin:4px 0 14px;border:1px solid #c9b3b7;border-radius:8px}button{background:#c8102e;color:#fff;border:0;padding:12px;width:100%;border-radius:10px;cursor:pointer;font:inherit}button:hover,button:focus,button:active{background:#a30d25;color:#fff;outline:none}.e{color:#c8102e}</style></head><body>
<div class="f"><h2>Buat Akun</h2><p>Akun ini untuk pelanggan baru.</p>@foreach($errors->all() as $e)<p class="e">{{ $e }}</p>@endforeach
<form method="post">@csrf<label>Nama lengkap</label><input name="name" value="{{ old('name') }}"><label>Surel</label><input type="email" name="email" value="{{ old('email') }}">
<label>Kata sandi (minimal 8 karakter)</label><input type="password" name="password"><label>Ulangi kata sandi</label><input type="password" name="password_confirmation"><button>Buat akun</button></form>
<p>Sudah punya akun? <a href="/masuk">Masuk</a></p></div></body></html>
