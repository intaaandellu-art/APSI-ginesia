@extends('layout')@section('content')
@php $nominal='Rp '.number_format((float)$p->jumlah_bayar,0,',','.'); $t=$info['tipe']; @endphp
<h2>Halaman Pembayaran <span class="sim">SIMULASI</span></h2><p>Halaman ini menggantikan Gerbang Pembayaran sungguhan selama masa uji. Semua nomor adalah data contoh dan tidak ada uang yang berpindah.</p>
<div class="card"><div class="rinci"><span>Nomor transaksi</span><b>{{ $p->id_transaksi }}</b><span>Metode</span><b>{{ $p->metode }}</b><span>Jumlah</span><b>{{ $nominal }}</b><span>Periode tagihan</span><b>{{ $p->tagihan->periode }}</b><span>Status</span><b>{{ $p->status_pembayaran }}</b></div></div>
@if($p->status_pembayaran==='Menunggu')
<div class="card"><div class="metode"><div>
@if($t==='qris')<div class="qris"><img src="{{ asset('images/qris-dummy.png') }}" alt="QRIS contoh"><p style="color:var(--mut);font-size:12.5px;margin:8px 0 0">Kode QR contoh (data dummy). Berlaku 15 menit.</p></div>
@elseif($t==='va')<b>Nomor Virtual Account {{ $info['bank'] }}</b><div class="nomor">{{ $info['nomor'] }}</div><div class="rinci"><span>Atas nama</span><b>{{ $info['atas_nama'] }}</b><span>Nominal</span><b>{{ $nominal }}</b></div>
@elseif($t==='ewallet')<b>Nomor tujuan {{ $p->metode }}</b><div class="nomor">{{ $info['nomor'] }}</div><div class="rinci"><span>Atas nama</span><b>{{ $info['atas_nama'] }}</b><span>Nominal</span><b>{{ $nominal }}</b></div>
@else<b>Transfer ke rekening {{ $info['bank'] }}</b><div class="nomor">{{ $info['norek'] }}</div><div class="rinci"><span>Atas nama</span><b>{{ $info['atas_nama'] }}</b><span>Nominal</span><b>{{ $nominal }}</b><span>Berita transfer</span><b>{{ $p->id_transaksi }}</b></div>@endif
</div><div><b>Cara membayar</b><ol style="line-height:1.7;padding-left:20px;font-size:14px">
@if($t==='qris')<li>Buka aplikasi mobile banking atau e-wallet Anda.</li><li>Pilih menu Scan atau Bayar.</li><li>Pindai kode QR di samping.</li><li>Periksa nominal, lalu konfirmasi pembayaran.</li>
@elseif($t==='va')<li>Buka aplikasi mobile banking {{ $info['bank'] }} atau ATM.</li><li>Pilih menu Transfer, lalu Virtual Account.</li><li>Masukkan nomor Virtual Account di samping.</li><li>Periksa nominal, lalu konfirmasi pembayaran.</li>
@elseif($t==='ewallet')<li>Buka aplikasi {{ $p->metode }}.</li><li>Pilih menu Kirim atau Transfer.</li><li>Masukkan nomor tujuan di samping.</li><li>Isi nominal sesuai tagihan, lalu konfirmasi.</li>
@else<li>Buka aplikasi mobile banking atau ATM.</li><li>Transfer ke rekening di samping.</li><li>Isi nominal sama persis dengan tagihan.</li><li>Cantumkan nomor transaksi pada berita transfer.</li>@endif
</ol><p style="font-size:12.5px;color:var(--mut)">Karena ini simulasi, gunakan tombol di bawah untuk meniru hasil pembayaran.</p></div></div><br>
<form method="post" action="{{ route('bayar.hasil',$p) }}">@csrf<button class="btn" name="hasil" value="berhasil">Bayar (berhasil)</button> <button class="btn" name="hasil" value="gagal" style="background:#999;box-shadow:none">Simulasikan gagal</button></form></div>
@else
<div class="card"><b>Pembayaran ini gagal.</b><p style="color:var(--mut)">Tagihan Anda tetap berstatus Belum dibayar.</p>
<form method="post" action="{{ route('bayar',$p->tagihan) }}" style="display:inline">@csrf<input type="hidden" name="method" value="{{ $p->metode }}"><button class="btn">Coba lagi</button></form> <a class="btn" style="background:#999;box-shadow:none" href="{{ route('tagihan') }}">Pilih metode lain</a></div>
@endif
@if(session('gagal'))
<div class="modal" id="modalGagal" role="dialog" aria-modal="true"><div class="box"><div class="x">✕</div><h3>Pembayaran Gagal</h3>
<p>Pembayaran dengan <b>{{ $p->metode }}</b> tidak dapat diproses.<br><small>Alasan: {{ session('gagal') }}</small></p><p>Tagihan Anda tetap berstatus <b>Belum dibayar</b>. Silakan coba lagi atau pilih metode lain.</p>
<div class="aksi"><form method="post" action="{{ route('bayar',$p->tagihan) }}">@csrf<input type="hidden" name="method" value="{{ $p->metode }}"><button class="btn">Coba lagi</button></form><a class="btn" style="background:#999;box-shadow:none" href="{{ route('tagihan') }}">Pilih metode lain</a></div>
<button type="button" class="tutup" onclick="document.getElementById('modalGagal').remove()">Tutup</button></div></div>
@endif
@endsection
