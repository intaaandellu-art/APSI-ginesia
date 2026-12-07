<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ginesia</title><style>
:root{--m:#8b0d1f;--r:#c8102e;--bg:#fff7f7}*{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,sans-serif;background:var(--bg);display:flex;min-height:100vh;color:#333}
aside{width:255px;background:var(--m);color:#fff;padding:30px 15px;display:flex;flex-direction:column}aside h1{margin:0 16px}aside small{margin:4px 16px 24px;opacity:.8}
aside a{color:#fff;padding:12px 16px;border-radius:10px;text-decoration:none;margin-bottom:4px}aside a.on{background:#fff;color:var(--m);font-weight:600}
main{flex:1;padding:30px 32px}h2{color:var(--m)}.card{background:#fff;border:1px solid #ecd5d8;border-radius:14px;padding:18px;margin-bottom:16px}
main a{color:var(--m)}main a:visited{color:var(--m)}main a.btn{color:#fff}
input,select,textarea{width:100%;padding:10px;border:1px solid #c9b3b7;border-radius:8px;margin:4px 0 12px}.btn{background:var(--r);color:#fff;border:0;padding:12px 20px;border-radius:10px;cursor:pointer;text-decoration:none;display:inline-block}
table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:8px;border-bottom:1px solid #f0e0e2}.err{color:var(--r)}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px}
.ico{display:inline-flex;width:34px;height:34px;align-items:center;justify-content:center;border-radius:8px;color:var(--m);background:#fdecee;margin-right:4px}main a.ico:hover{background:var(--r);color:#fff}
.out{width:100%;background:transparent;border:1px solid #fff;color:#fff;padding:12px;border-radius:10px;cursor:pointer;font:inherit}.out:hover,.out:focus,.out:active{background:rgba(255,255,255,.18);color:#fff;outline:none}
.btn:hover,.btn:focus,.btn:active{background:#a30d25;color:#fff;outline:none}button{font-family:inherit}@media(max-width:700px){body{flex-direction:column}aside{width:100%}}</style></head><body>
@php $role=auth()->user()->role; $on=fn(...$r)=>request()->routeIs(...$r)?'on':''; @endphp
<aside><h1>Ginesia</h1><small>{{ auth()->user()->name }} · {{ ['pelanggan'=>'Pelanggan','teknisi'=>'Teknisi','admin'=>'Administrator','superadmin'=>'Super Admin'][$role] }}</small>
<a href="{{ route('beranda') }}" class="{{ $on('beranda') }}">Beranda</a>
@if($role=='pelanggan')<a href="{{ route('daftar') }}" class="{{ $on('daftar*') }}">Daftar Pemasangan</a><a href="{{ route('tagihan') }}" class="{{ $on('tagihan','bayar*') }}">Tagihan</a>@endif
@if($role=='teknisi')<a href="{{ route('teknisi.index') }}" class="{{ $on('teknisi.*') }}">Pemasangan</a>@endif
@if(in_array($role,['admin','superadmin']))<a href="{{ route('admin.regs') }}" class="{{ $on('admin.reg*') }}">Data Pendaftaran</a><a href="{{ route('admin.reports') }}" class="{{ $on('admin.reports') }}">Rekap Laporan</a><a href="{{ route('admin.contracts') }}" class="{{ $on('admin.contracts*') }}">Kontrak</a>@endif
@if($role=='superadmin')<a href="{{ route('admin.users') }}" class="{{ $on('admin.users*') }}">Pengguna</a>@endif
<form method="post" action="{{ route('logout') }}" style="margin-top:auto">@csrf<button class="out">Keluar</button></form></aside>
<main>@yield('content')</main></body></html>