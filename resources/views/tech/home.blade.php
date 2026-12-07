@extends('layout')@section('content')<h2>Beranda</h2><p>Selamat datang, {{ auth()->user()->name }}.</p><div class="grid"><div class="card">Menunggu<h2>{{ $wait }}</h2></div><div class="card">Dikerjakan<h2>{{ $doing }}</h2></div><div class="card">Selesai<h2>{{ $done }}</h2></div></div>
<a class="btn" href="{{ route('teknisi.index') }}">Buka daftar pemasangan</a>@endsection
