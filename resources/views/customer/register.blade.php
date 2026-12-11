@extends('layout')@section('content')<h2>Daftar Pemasangan Wi-Fi</h2><p>Isi data, tandai lokasi, dan unggah KTP.</p>
<div class="card">@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
<form method="post" enctype="multipart/form-data">@csrf
<label>Nomor KTP (NIK, 16 digit)</label><input name="nik" maxlength="16" value="{{ old('nik',$pel->nik ?? '') }}"><label>Nomor HP</label><input name="phone" value="{{ old('phone',$pel->nomor_hp ?? '') }}">
<label>Alamat sesuai KTP</label><input name="ktp_address" value="{{ old('ktp_address',$pel->alamat ?? '') }}"><label>Alamat pemasangan</label><input name="install_address" value="{{ old('install_address') }}">
<label>Tahu Ginesia dari mana?</label><select name="sumber_informasi"><option value="">Pilih salah satu</option>@foreach(['Instagram','Facebook','WhatsApp','Teman atau keluarga','Sales','Spanduk atau brosur','Website','Lainnya'] as $s)<option @selected(old('sumber_informasi',$pel->sumber_informasi ?? '')==$s)>{{ $s }}</option>@endforeach</select>
<div class="grid"><div><label>Lintang (latitude)</label><input name="lat" id="lat" value="{{ old('lat') }}"></div><div><label>Bujur (longitude)</label><input name="lng" id="lng" value="{{ old('lng') }}"></div></div>
<div id="map" style="height:240px;border-radius:10px;margin-bottom:12px"></div>
<label>Unggah foto KTP (maks. 2 MB)</label><input type="file" name="ktp_photo" accept="image/*">
<label><input type="checkbox" name="agree" value="1" style="width:auto" checked> Saya setuju berlangganan minimal 1 tahun</label><br><button class="btn">Kirim pendaftaran</button></form></div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>const m=L.map('map').setView([-6.82,107.14],13);L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(m);let k;
m.on('click',e=>{k&&k.remove();k=L.marker(e.latlng).addTo(m);lat.value=e.latlng.lat.toFixed(7);lng.value=e.latlng.lng.toFixed(7)})</script>@endsection
