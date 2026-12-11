@extends('layout')@section('content')<h2>Halaman Pembayaran (Simulasi)</h2><p>Halaman ini menggantikan Gerbang Pembayaran sungguhan selama masa uji.</p>
<div class="card">Nomor transaksi {{ $p->id_transaksi }}<br>Metode {{ $p->metode }}<br>Jumlah Rp {{ number_format((float)$p->jumlah_bayar,0,',','.') }}
<form method="post" action="{{ route('bayar.hasil',$p) }}">@csrf<button class="btn" name="hasil" value="berhasil">Bayar (berhasil)</button> <button class="btn" name="hasil" value="gagal" style="background:#999">Simulasikan gagal</button></form></div>@endsection
