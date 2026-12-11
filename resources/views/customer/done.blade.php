@extends('layout')@section('content')<h2>Pendaftaran Terkirim</h2><p>Data Anda tersimpan dan menunggu pemeriksaan administrator.</p>
<div class="card"><ol><li>Pendaftaran terkirim</li><li>Pemeriksaan admin</li><li>Penilaian kelayakan oleh teknisi</li><li>Pemasangan dan aktivasi</li></ol></div>
<div class="card">Alamat pemasangan: {{ $reg->alamat_pemasangan }}<br>Tanggal daftar: {{ $reg->tanggal_daftar->translatedFormat('d F Y') }}<br>Status: {{ $reg->status_pendaftaran }}</div><a class="btn" href="{{ route('beranda') }}">Kembali ke beranda</a>@endsection
