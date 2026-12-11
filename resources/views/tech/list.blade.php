@extends('layout')@section('content')<h2>Pemasangan Wi-Fi</h2><p>Nilai kelayakan lokasi, ubah status pemasangan, lalu isi laporan.</p><div class="card"><table>
<tr><th>Pelanggan</th><th>Alamat pemasangan</th><th>Kelayakan</th><th>Status</th><th>Aksi</th></tr>
@forelse($rows as $p)@php $pn=$p->pendaftaran->penilaian; @endphp<tr><td>{{ $p->pendaftaran->pelanggan->pengguna->nama }}</td><td>{{ $p->pendaftaran->alamat_pemasangan }}</td>
<td>{{ $pn ? $pn->status_kelayakan.' (Nilai '.number_format((float)$pn->skor_akhir,3,',','.').')' : 'Belum dinilai' }}</td><td>{{ $p->status_pemasangan }}</td>
<td style="white-space:nowrap"><x-ico n="calc" t="Nilai kelayakan" :href="route('teknisi.nilai',$p)"/><x-ico n="edit" t="Ubah status" :href="route('teknisi.status',$p)"/><x-ico n="file" t="Isi laporan" :href="route('teknisi.laporan',$p)"/></td></tr>
@empty<tr><td colspan="5" class="emp"><b>Belum ada pemasangan</b>Pendaftaran yang disetujui admin dan ditugaskan kepada Anda akan tampil di sini.</td></tr>@endforelse</table></div>@endsection
