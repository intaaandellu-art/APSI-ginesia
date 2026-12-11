@extends('layout')@section('content')<h2>Ubah Pengguna</h2><p>Perbarui akun dan perannya. Kosongkan kata sandi jika tidak diganti.</p><div class="card" style="max-width:640px">@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
<form method="post" action="{{ route('admin.users.update',$user) }}">@csrf @method('PUT')
<label>Nama</label><input name="name" value="{{ old('name',$user->nama) }}"><label>Surel (nama pengguna)</label><input type="email" name="email" value="{{ old('email',$user->email) }}">
<label>Kata sandi baru (minimal 8 karakter)</label><input type="password" name="password">
<label>Peran</label><select name="role">@foreach(['teknisi'=>'Teknisi','admin'=>'Administrator','pelanggan'=>'Pelanggan','superadmin'=>'Super Admin'] as $v=>$l)<option value="{{ $v }}" @selected(old('role',$user->peran)==$v)>{{ $l }}</option>@endforeach</select>
<label>Nomor HP (khusus teknisi)</label><input name="phone" value="{{ old('phone',optional($user->teknisi)->nomor_hp) }}"><label>Wilayah kerja (khusus teknisi)</label><input name="work_area" value="{{ old('work_area',optional($user->teknisi)->wilayah_kerja) }}">
<button class="btn">Simpan</button> <a href="{{ route('admin.users') }}">Batal</a></form></div>@endsection
