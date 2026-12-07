@extends('layout')@section('content')<h2>Nilai Kelayakan Lokasi</h2><p>{{ $reg->user->name }} - {{ $reg->install_address }}</p><div class="card"><b>Data lokasi (metode TOPSIS)</b>
<form method="post">@csrf<label>Jarak ke tiang atau titik distribusi (meter)</label><input type="number" name="jarak" value="150">
<label>Kemudahan tarik kabel (1 sangat sulit - 5 sangat mudah)</label><input type="number" name="kabel" min="1" max="5" value="3">
<label>Listrik memadai (1 tidak tersedia - 5 sangat memadai)</label><input type="number" name="listrik" min="1" max="5" value="5">
<label>Kepadatan penduduk (1 jarang - 5 sangat padat)</label><input type="number" name="padat" min="1" max="5" value="3"><button class="btn">Hitung nilai</button></form></div>
<div class="card"><b>Aturan penilaian</b><p>Nilai C = D⁻ / (D⁺ + D⁻). Layak jika C minimal 0,50 dan jarak tidak lebih dari 300 meter.</p></div>@endsection
