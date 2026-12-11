<?php
namespace App\Http\Controllers;
use App\Models\{Pemasangan,KriteriaKelayakan,PenilaianKelayakan,DetailPenilaian,LaporanPemasangan}; use App\Services\Topsis; use Illuminate\Http\Request;
class TechController extends Controller {
  private function milik(Pemasangan $p){ abort_unless($p->teknisi && $p->teknisi->id_pengguna === auth()->id(), 403); }
  function index(){
    $id = optional(auth()->user()->teknisi)->id_teknisi ?? 0;
    $rows = Pemasangan::where('id_teknisi',$id)->with('pendaftaran.pelanggan.pengguna','pendaftaran.penilaian')->latest('id_pemasangan')->get();
    return view('tech.list', compact('rows'));
  }
  function scoreForm(Pemasangan $pemasangan){
    $this->milik($pemasangan);
    $kriteria = KriteriaKelayakan::orderBy('id_kriteria')->get();
    $pn = $pemasangan->pendaftaran->penilaian;
    $nilai = $pn ? $pn->detail->pluck('nilai','id_kriteria')->all() : [];
    return view('tech.score', compact('pemasangan','kriteria','nilai'));
  }
  function score(Request $r, Pemasangan $pemasangan){
    $this->milik($pemasangan);
    $kri = KriteriaKelayakan::orderBy('id_kriteria')->get(); $rules = [];
    foreach ($kri as $k) $rules['nilai.'.$k->id_kriteria] = Topsis::isJarak($k) ? 'required|numeric|min:0' : 'required|integer|between:1,5';
    $d = $r->validate($rules); $nilai = $d['nilai'];
    $res = Topsis::hitung($kri, $nilai);
    $pn = PenilaianKelayakan::updateOrCreate(['id_pendaftaran'=>$pemasangan->id_pendaftaran],
      ['tanggal_penilaian'=>now()->toDateString(),'skor_akhir'=>$res['c'],'status_kelayakan'=>$res['layak']?'Layak':'Tidak layak']);
    DetailPenilaian::where('id_penilaian',$pn->id_penilaian)->delete();
    foreach ($kri as $k) DetailPenilaian::create(['id_penilaian'=>$pn->id_penilaian,'id_kriteria'=>$k->id_kriteria,'nilai'=>$nilai[$k->id_kriteria]]);
    return redirect()->route('teknisi.status', $pemasangan);
  }
  function status(Pemasangan $pemasangan){
    $this->milik($pemasangan);
    $pn = $pemasangan->pendaftaran->penilaian; $hasil = null;
    if ($pn) { $kri = KriteriaKelayakan::orderBy('id_kriteria')->get(); $hasil = Topsis::hitung($kri, $pn->detail->pluck('nilai','id_kriteria')->all()); }
    return view('tech.status', compact('pemasangan','pn','hasil'));
  }
  function setStatus(Request $r, Pemasangan $pemasangan){
    $this->milik($pemasangan);
    $r->validate(['status'=>'required|in:Menunggu,Dikerjakan,Selesai']);
    $layak = optional($pemasangan->pendaftaran->penilaian)->status_kelayakan === 'Layak';
    if ($r->status !== 'Menunggu' && !$layak)
      return back()->withErrors(['status'=>'Status Dikerjakan atau Selesai hanya bisa dipilih bila lokasi berstatus Layak.']);
    $pemasangan->update(['status_pemasangan'=>$r->status,'tanggal_pemasangan'=>$r->status==='Selesai' ? now()->toDateString() : $pemasangan->tanggal_pemasangan]);
    return back()->with('ok','Status pemasangan disimpan.');
  }
  function reportForm(Pemasangan $pemasangan){ $this->milik($pemasangan); return view('tech.report', ['pemasangan'=>$pemasangan,'laporan'=>$pemasangan->laporan]); }
  function reportSave(Request $r, Pemasangan $pemasangan){
    $this->milik($pemasangan);
    $d = $r->validate(['report_date'=>'required|date','content'=>'required|max:255','device_data'=>'nullable|max:255']);
    LaporanPemasangan::updateOrCreate(['id_pemasangan'=>$pemasangan->id_pemasangan],
      ['tanggal_laporan'=>$d['report_date'],'isi_laporan'=>$d['content'],'data_perangkat'=>$d['device_data'] ?? null]);
    return redirect()->route('teknisi.index')->with('ok','Laporan tersimpan.');
  }
}
