@extends('layout')@section('content')<h2>Nilai Kelayakan Lokasi</h2><p>{{ $pemasangan->pendaftaran->pelanggan->pengguna->nama }} - {{ $pemasangan->pendaftaran->alamat_pemasangan }}</p>
@php $hint=['Jarak'=>'(meter)','Kemudahan'=>'(1 sangat sulit sampai 5 sangat mudah)','Listrik'=>'(1 tidak tersedia sampai 5 sangat memadai)','Kepadatan'=>'(1 jarang sampai 5 sangat padat)']; @endphp
<div class="card"><b>Data lokasi (metode TOPSIS)</b>@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
<form method="post">@csrf
@foreach($kriteria as $k)<label>{{ $k->nama_kriteria }} {{ $hint[explode(' ',$k->nama_kriteria)[0]] ?? '(1 sampai 5)' }}</label><input type="number" name="nilai[{{ $k->id_kriteria }}]" step="any" value="{{ old('nilai.'.$k->id_kriteria, isset($nilai[$k->id_kriteria]) ? (float)$nilai[$k->id_kriteria] : '') }}">@endforeach
<button class="btn">Hitung nilai</button></form></div>
<div class="card"><b>Aturan penilaian</b><p>Nilai C = D⁻ / (D⁺ + D⁻). Layak jika C minimal 0,50 dan jarak tidak lebih dari 300 meter.</p></div>@endsection
