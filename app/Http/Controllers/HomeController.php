<?php
namespace App\Http\Controllers;
use App\Models\{Pendaftaran,Kontrak,Pemasangan,LaporanPemasangan,User};
class HomeController extends Controller {
  function __invoke(){
    $u = auth()->user();
    if ($u->peran === 'pelanggan') {
      $pel = $u->pelanggan;
      $reg = $pel ? Pendaftaran::where('id_pelanggan',$pel->id_pelanggan)->latest('id_pendaftaran')->first() : null;
      $kon = $pel ? Kontrak::where('id_pelanggan',$pel->id_pelanggan)->latest('id_kontrak')->first() : null;
      $riwayat = $pel ? $pel->tagihan()->orderByDesc('tagihan.periode')->take(3)->get() : collect();
      $aktif = $pel ? $pel->tagihan()->where('tagihan.status_tagihan','!=','Lunas')->orderBy('tagihan.jatuh_tempo')->first() : null;
      return view('customer.home', compact('reg','kon','riwayat','aktif'));
    }
    if ($u->peran === 'teknisi') {
      $id = optional($u->teknisi)->id_teknisi ?? 0;
      $q = fn($s) => Pemasangan::where('id_teknisi',$id)->where('status_pemasangan',$s)->count();
      $rows = Pemasangan::where('id_teknisi',$id)->with('pendaftaran.pelanggan.pengguna','pendaftaran.penilaian')->latest('id_pemasangan')->get();
      return view('tech.home', ['wait'=>$q('Menunggu'),'doing'=>$q('Dikerjakan'),'done'=>$q('Selesai'),'rows'=>$rows]);
    }
    return view('admin.home', [
      'pending'=>Pendaftaran::where('status_pendaftaran','Menunggu')->count(),
      'expiring'=>Kontrak::where('status_kontrak','Aktif')->whereDate('tanggal_berakhir','<=',now()->addDays(60))->count(),
      'reports'=>LaporanPemasangan::whereMonth('tanggal_laporan',now()->month)->whereYear('tanggal_laporan',now()->year)->count(),
      'users'=>User::count(),
      'regs'=>Pendaftaran::with('pelanggan.pengguna')->latest('id_pendaftaran')->get()]);
  }
}
