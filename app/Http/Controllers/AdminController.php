<?php
namespace App\Http\Controllers;
use App\Models\{Pendaftaran,Pemasangan,Teknisi,Kontrak,Tagihan,LaporanPemasangan,KriteriaKelayakan,User};
use App\Services\WhatsApp; use Illuminate\Http\Request; use Illuminate\Support\Facades\{DB,Hash};
class AdminController extends Controller {
  function regs(){ return view('admin.regs', ['regs'=>Pendaftaran::with('pelanggan.pengguna','penilaian')->latest('id_pendaftaran')->get()]); }
  function regShow(Pendaftaran $pendaftaran){
    return view('admin.reg', ['reg'=>$pendaftaran->load('pelanggan.pengguna','pemasangan'),'teknisi'=>Teknisi::with('pengguna')->get()]);
  }
  function regUpdate(Request $r, Pendaftaran $pendaftaran){
    $d = $r->validate(['status'=>'required|in:Menunggu,Disetujui,Ditolak','id_teknisi'=>'required_if:status,Disetujui|nullable|exists:teknisi,id_teknisi'],
      ['id_teknisi.required_if'=>'Pilih teknisi terlebih dahulu sebelum menyetujui pendaftaran.']);
    DB::transaction(function () use ($d, $pendaftaran) {
      $sebelumnya = $pendaftaran->status_pendaftaran;
      $pendaftaran->update(['status_pendaftaran'=>$d['status']]);
      if ($d['status'] === 'Disetujui') {
        $pas = $pendaftaran->pemasangan;
        if ($pas) $pas->update(['id_teknisi'=>$d['id_teknisi']]);
        else Pemasangan::create(['id_pendaftaran'=>$pendaftaran->id_pendaftaran,'id_teknisi'=>$d['id_teknisi'],'status_pemasangan'=>'Menunggu']);
        if ($sebelumnya !== 'Disetujui') { // kontrak 1 tahun dan tagihan pertama dibuat otomatis
          $k = Kontrak::create(['id_pelanggan'=>$pendaftaran->id_pelanggan,'tanggal_mulai'=>now()->toDateString(),'tanggal_berakhir'=>now()->addYear()->toDateString(),'status_kontrak'=>'Aktif']);
          Tagihan::create(['id_kontrak'=>$k->id_kontrak,'periode'=>now()->format('Y-m'),'jumlah'=>200000,'jatuh_tempo'=>now()->day(10)->addMonth()->toDateString(),'status_tagihan'=>'Belum dibayar']);
        }
      }
    });
    return redirect()->route('admin.regs');
  }
  function reports(Request $r){
    $q = LaporanPemasangan::with('pemasangan.pendaftaran.pelanggan.pengguna','pemasangan.teknisi.pengguna')
      ->when($r->from, fn($x)=>$x->whereDate('tanggal_laporan','>=',$r->from))->when($r->to, fn($x)=>$x->whereDate('tanggal_laporan','<=',$r->to))->orderBy('tanggal_laporan');
    if ($r->has('csv')) {
      return response()->streamDownload(function () use ($q) {
        $o = fopen('php://output','w'); fputcsv($o,['Tanggal','Pelanggan','Teknisi','Status','Isi laporan']);
        foreach ($q->get() as $x) fputcsv($o,[$x->tanggal_laporan->format('Y-m-d'),$x->pemasangan->pendaftaran->pelanggan->pengguna->nama,$x->pemasangan->teknisi->pengguna->nama,$x->pemasangan->status_pemasangan,$x->isi_laporan]);
        fclose($o); }, 'rekap-laporan.csv');
    }
    return view('admin.reports', ['rows'=>$q->get(),'from'=>$r->from,'to'=>$r->to]);
  }
  function contracts(){ return view('admin.contracts', ['rows'=>Kontrak::with('pelanggan.pengguna')->where('status_kontrak','Aktif')->whereDate('tanggal_berakhir','<=',now()->addDays(60))->get()]); }
  function contract(Kontrak $kontrak){ return view('admin.contract', ['c'=>$kontrak->load('pelanggan.pengguna','tagihan')]); }
  function decide(Request $r, Kontrak $kontrak){
    if ($r->keputusan === 'perpanjang') {
      $kontrak->update(['tanggal_berakhir'=>$kontrak->tanggal_berakhir->copy()->addMonths(12)->toDateString()]);
      WhatsApp::kirim($kontrak->pelanggan->nomor_hp, "Halo {$kontrak->pelanggan->pengguna->nama}, kontrak Wi-Fi Ginesia Anda diperpanjang 12 bulan hingga {$kontrak->tanggal_berakhir->translatedFormat('d F Y')}. Terima kasih.");
    } else $kontrak->update(['status_kontrak'=>'Tidak diperpanjang']);
    return redirect()->route('admin.contracts');
  }
  function users(){ return view('admin.users', ['users'=>User::orderBy('peran')->orderBy('id_pengguna')->get()]); }
  function userForm(){ return view('admin.user_form'); }
  function userStore(Request $r){
    $d = $r->validate(['name'=>'required|max:255','email'=>'required|email|max:100|unique:pengguna,email','password'=>'required|min:8',
      'role'=>'required|in:pelanggan,teknisi,admin,superadmin','phone'=>'required_if:role,teknisi|nullable|max:15','work_area'=>'required_if:role,teknisi|nullable|max:100']);
    $u = User::create(['nama'=>$d['name'],'email'=>$d['email'],'kata_sandi'=>Hash::make($d['password']),'peran'=>$d['role']]);
    if ($d['role'] === 'teknisi') $u->teknisi()->create(['nomor_hp'=>$d['phone'],'wilayah_kerja'=>$d['work_area']]);
    return redirect()->route('admin.users');
  }
  function userEdit(User $user){ return view('admin.user_edit', ['user'=>$user->load('teknisi')]); }
  function userUpdate(Request $r, User $user){
    $d = $r->validate(['name'=>'required|max:255','email'=>'required|email|max:100|unique:pengguna,email,'.$user->id_pengguna.',id_pengguna','password'=>'nullable|min:8',
      'role'=>'required|in:pelanggan,teknisi,admin,superadmin','phone'=>'required_if:role,teknisi|nullable|max:15','work_area'=>'required_if:role,teknisi|nullable|max:100']);
    abort_if($user->id_pengguna === auth()->id() && $d['role'] !== 'superadmin', 422, 'Tidak dapat menurunkan peran akun sendiri.');
    $data = ['nama'=>$d['name'],'email'=>$d['email'],'peran'=>$d['role']];
    if (!empty($d['password'])) $data['kata_sandi'] = Hash::make($d['password']);
    $user->update($data);
    if ($d['role'] === 'teknisi') $user->teknisi()->updateOrCreate(['id_pengguna'=>$user->id_pengguna],['nomor_hp'=>$d['phone'],'wilayah_kerja'=>$d['work_area']]);
    return redirect()->route('admin.users');
  }
  function kriteria(){ return view('admin.kriteria', ['rows'=>KriteriaKelayakan::orderBy('id_kriteria')->get()]); }
  function kriteriaUpdate(Request $r){
    $rows = KriteriaKelayakan::orderBy('id_kriteria')->get(); $rules = [];
    foreach ($rows as $k) $rules['bobot.'.$k->id_kriteria] = 'required|numeric|min:0|max:1';
    $d = $r->validate($rules);
    if (abs(array_sum($d['bobot']) - 1) > 0.001) return back()->withInput()->withErrors(['bobot'=>'Total bobot harus tepat 1,00.']);
    foreach ($rows as $k) $k->update(['bobot'=>$d['bobot'][$k->id_kriteria]]);
    return back()->with('ok','Bobot kriteria disimpan.');
  }
}
