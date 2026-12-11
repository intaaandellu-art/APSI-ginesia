@extends('layout')@section('content')<h2>Kriteria Kelayakan</h2><p>Atur bobot kriteria metode TOPSIS. Total bobot harus tepat 1,00.</p>
<div class="card" style="max-width:720px">@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
<form method="post" action="{{ route('admin.kriteria.update') }}">@csrf
<table><tr><th>Kriteria</th><th>Jenis</th><th>Bobot</th></tr>
@foreach($rows as $k)<tr><td>{{ $k->nama_kriteria }}</td><td>{{ $k->jenis }}</td><td><input type="number" step="0.01" min="0" max="1" name="bobot[{{ $k->id_kriteria }}]" value="{{ old('bobot.'.$k->id_kriteria, number_format((float)$k->bobot,2,'.','')) }}" style="margin:0;max-width:120px"></td></tr>@endforeach
<tr><td colspan="2"><b>Total</b></td><td><b>{{ number_format((float)$rows->sum('bobot'),2,',','.') }}</b></td></tr></table><br>
<small style="color:var(--mut)">Lokasi dinyatakan Layak bila nilai C minimal 0,50 dan jarak tidak lebih dari 300 meter. Bobot adalah asumsi perancangan yang perlu divalidasi oleh Ginesia.</small><br><br>
<button class="btn">Simpan bobot</button></form></div>@endsection
