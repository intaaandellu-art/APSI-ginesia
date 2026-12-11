<?php
namespace App\Http\Controllers;
use App\Models\{Pelanggan,Pendaftaran,Tagihan,Pembayaran}; use App\Services\MetodePembayaran; use Illuminate\Http\Request; use Illuminate\Support\Str; use Illuminate\Validation\Rule;
class CustomerController extends Controller {
  private function milik($pelanggan){ abort_unless($pelanggan && $pelanggan->id_pengguna === auth()->id(), 403); }
  function regForm(){ return view('customer.register', ['pel'=>auth()->user()->pelanggan]); }
  function regStore(Request $r){
    $d = $r->validate(['nik'=>'required|digits:16','phone'=>'required|max:15','ktp_address'=>'required|max:100','install_address'=>'required|max:100',
      'lat'=>'required|numeric','lng'=>'required|numeric','ktp_photo'=>'required|image|max:2048','sumber_informasi'=>'nullable|max:50','agree'=>'accepted'],
      ['nik.digits'=>'NIK harus terdiri atas 16 digit.','ktp_photo.required'=>'Foto KTP wajib diisi.']);
    $u = auth()->user(); $pel = $u->pelanggan;
    if ($pel && $pel->tagihan()->where('tagihan.status_tagihan','!=','Lunas')->exists())
      return back()->withInput()->withErrors(['nik'=>'Anda masih memiliki tunggakan.']);
    $foto = $r->file('ktp_photo')->store('ktp','public');
    $pel = Pelanggan::updateOrCreate(['id_pengguna'=>$u->id_pengguna],
      ['nik'=>$d['nik'],'nomor_hp'=>$d['phone'],'alamat'=>$d['ktp_address'],'foto_ktp'=>$foto,'sumber_informasi'=>$d['sumber_informasi'] ?? null]);
    $reg = Pendaftaran::create(['id_pelanggan'=>$pel->id_pelanggan,'tanggal_daftar'=>now()->toDateString(),'alamat_pemasangan'=>$d['install_address'],
      'latitude'=>$d['lat'],'longitude'=>$d['lng'],'status_pendaftaran'=>'Menunggu']);
    return redirect()->route('daftar.sukses', $reg);
  }
  function regDone(Pendaftaran $pendaftaran){ $this->milik($pendaftaran->pelanggan); return view('customer.done', ['reg'=>$pendaftaran]); }
  function bills(){
    $pel = auth()->user()->pelanggan;
    $semua = $pel ? $pel->tagihan()->orderByDesc('tagihan.periode')->get() : collect();
    $aktif = $semua->where('status_tagihan','!=','Lunas')->sortBy('jatuh_tempo')->first();
    $kontrak = $pel ? $pel->kontrak()->latest('id_kontrak')->first() : null;
    $grup = MetodePembayaran::grup();
    return view('customer.bills', compact('semua','aktif','kontrak','grup'));
  }
  function pay(Request $r, Tagihan $tagihan){
    $this->milik($tagihan->kontrak->pelanggan);
    abort_if($tagihan->status_tagihan === 'Lunas', 422, 'Tagihan ini sudah lunas.');
    $d = $r->validate(['method'=>['required', Rule::in(MetodePembayaran::nama())]], ['method.in'=>'Metode pembayaran tidak dikenal.']);
    $p = Pembayaran::create(['id_tagihan'=>$tagihan->id_tagihan,'metode'=>$d['method'],'jumlah_bayar'=>$tagihan->jumlah,
      'status_pembayaran'=>'Menunggu','id_transaksi'=>'TRX-'.strtoupper(Str::random(12))]);
    return redirect()->route('pembayaran.show', $p);
  }
  function payShow(Pembayaran $pembayaran){
    $pel = $pembayaran->tagihan->kontrak->pelanggan; $this->milik($pel);
    if ($pembayaran->status_pembayaran === 'Berhasil') return redirect()->route('pembayaran.bukti', $pembayaran);
    return view('customer.pay', ['p'=>$pembayaran,'info'=>MetodePembayaran::detail($pembayaran->metode, $pel->id_pelanggan)]);
  }
  function payResult(Request $r, Pembayaran $pembayaran){
    $this->milik($pembayaran->tagihan->kontrak->pelanggan);
    if ($pembayaran->status_pembayaran !== 'Menunggu') return redirect()->route('pembayaran.show', $pembayaran);
    if ($r->input('hasil') === 'berhasil') {
      $pembayaran->update(['status_pembayaran'=>'Berhasil','tanggal_bayar'=>now()->toDateString()]);
      $pembayaran->tagihan->update(['status_tagihan'=>'Lunas']);
      return redirect()->route('pembayaran.bukti', $pembayaran);
    }
    $pembayaran->update(['status_pembayaran'=>'Gagal','tanggal_bayar'=>null]); // status tagihan tetap Belum dibayar
    $alasan = collect(['Saldo atau limit tidak mencukupi','Waktu pembayaran habis','Transaksi ditolak oleh penyedia pembayaran (simulasi)'])->random();
    return redirect()->route('pembayaran.show', $pembayaran)->with('gagal', $alasan);
  }
  function receipt(Pembayaran $pembayaran){
    $this->milik($pembayaran->tagihan->kontrak->pelanggan);
    return view('customer.receipt', ['p'=>$pembayaran]);
  }
}
