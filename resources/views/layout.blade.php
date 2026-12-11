@php
$u=auth()->user(); $role=$u->peran;
$ro=['pelanggan'=>'Pelanggan','teknisi'=>'Teknisi','admin'=>'Administrator','superadmin'=>'Super Admin'][$role];
$ik=['home'=>'<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>','wifi'=>'<path d="M5 12.5a10 10 0 0114 0M8.5 16a5 5 0 017 0"/><circle cx="12" cy="19.5" r="1"/>',
'bill'=>'<path d="M5 3h14v18l-3-2-2 2-2-2-2 2-2-2-3 2z"/><path d="M9 8h6M9 12h6"/>','job'=>'<rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 2h6v4H9zM9 12h6M9 16h4"/>',
'list'=>'<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>','chart'=>'<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>',
'doc'=>'<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M9 15l2 2 4-4"/>','users'=>'<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6M17 5a3.5 3.5 0 010 7M22 20c0-2.5-1.5-4.5-4-5.5"/>',
'tune'=>'<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>'];
$n=fn($rt,$lb,$ic,$act)=>'<a href="'.route($rt).'" class="'.(request()->routeIs(...$act)?'on':'').'"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.$ik[$ic].'</svg>'.$lb.'</a>';
$ini=collect(explode(' ',$u->nama))->take(2)->map(fn($w)=>strtoupper(mb_substr($w,0,1)))->join('');
@endphp
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ginesia</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/ginesia.css') }}"></head><body>
<aside class="side"><div class="brand"><span class="logo"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M2.5 9a14 14 0 0119 0M6 12.8a9 9 0 0112 0M9.4 16.4a4 4 0 015.2 0"/><circle cx="12" cy="20" r="1.2" fill="currentColor"/></svg></span><div><b>Ginesia</b><small>PT Giga Network Indonesia</small></div></div>
<nav>{!! $n('beranda','Beranda','home',['beranda']) !!}
@if($role=='pelanggan'){!! $n('daftar','Daftar Pemasangan','wifi',['daftar*']) !!}{!! $n('tagihan','Tagihan','bill',['tagihan','bayar*','pembayaran*']) !!}@endif
@if($role=='teknisi'){!! $n('teknisi.index','Pemasangan','job',['teknisi.*']) !!}@endif
@if(in_array($role,['admin','superadmin'])){!! $n('admin.regs','Data Pendaftaran','list',['admin.reg*']) !!}{!! $n('admin.reports','Rekap Laporan','chart',['admin.reports']) !!}{!! $n('admin.contracts','Kontrak','doc',['admin.contract*']) !!}@endif
@if($role=='superadmin'){!! $n('admin.users','Pengguna','users',['admin.users*']) !!}{!! $n('admin.kriteria','Kriteria Kelayakan','tune',['admin.kriteria*']) !!}@endif</nav>
<div class="me"><span class="av">{{ $ini }}</span><div><b>{{ $u->nama }}</b><small>{{ $ro }}</small></div></div>
<form method="post" action="{{ route('logout') }}">@csrf<button class="out">Keluar</button></form></aside>
<div class="wrap"><header class="top"><span>{{ now()->translatedFormat('l, d F Y') }}</span><span class="chip">{{ $ro }}</span></header>
<main>@if(session('ok'))<div class="card" style="border-left:4px solid #2e9d62;padding:12px 18px">{{ session('ok') }}</div>@endif @yield('content')</main><footer>© {{ date('Y') }} PT Giga Network Indonesia · Cianjur</footer></div>
<script>
const M={'Menunggu':'warn','Belum dinilai':'gray','Disetujui':'info','Dikerjakan':'info','Selesai':'ok','Layak':'ok','Tidak layak':'bad','Lunas':'ok','Belum dibayar':'warn','Aktif':'ok','Berhasil':'ok','Gagal':'bad','Ditolak':'bad','Tidak diperpanjang':'gray'};
const K=Object.keys(M).sort((a,b)=>b.length-a.length);
document.querySelectorAll('td').forEach(td=>{if(td.children.length)return;const t=td.textContent.trim();
 const k=K.find(k=>t===k||t.startsWith(k+' ('));if(!k)return;
 td.innerHTML='<span class="badge '+M[k]+'">'+k+'</span>'+(t===k?'':' <small>'+t.slice(k.length+1)+'</small>');});
</script></body></html>
