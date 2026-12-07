<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Masuk - Ginesia</title><style>body{font-family:Inter,sans-serif;background:#fff7f7;display:flex;justify-content:center;padding:60px}
.b{background:#8b0d1f;color:#fff;padding:40px;border-radius:16px 0 0 16px;width:320px}.f{background:#fff;padding:40px;border-radius:0 16px 16px 0;width:340px}
input{width:100%;padding:10px;margin:4px 0 14px;border:1px solid #c9b3b7;border-radius:8px}button{background:#c8102e;color:#fff;border:0;padding:12px;width:100%;border-radius:10px;cursor:pointer;font:inherit}button:hover,button:focus,button:active{background:#a30d25;color:#fff;outline:none}.e{color:#c8102e}</style></head><body>
<div class="f"><h2>Masuk</h2><p>Isi akun Anda. Menu akan menyesuaikan peran.</p>@error('email')<p class="e">{{ $message }}</p>@enderror
<form method="post">@csrf<label>Nama pengguna (surel)</label><input type="email" name="email" value="{{ old('email') }}" placeholder="nama@contoh.com">
<label>Kata sandi</label><input type="password" name="password" placeholder="Masukkan kata sandi"><button>Masuk</button></form>
<p>Belum berlangganan? <a href="/buat-akun">Buat akun dan daftar pemasangan</a></p></div>
<div class="b"><h1>Ginesia</h1><p>Pendaftaran, pemasangan, tagihan, dan kontrak dalam satu aplikasi.</p><ul><li>Daftar pemasangan Wi-Fi secara daring</li><li>Pantau tagihan dan pengingat pembayaran</li><li>Kelayakan lokasi dihitung otomatis dengan metode TOPSIS</li></ul><small>PT Giga Network Indonesia · Cianjur</small></div></body></html>
