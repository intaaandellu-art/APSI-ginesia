<?php
namespace App\Http\Controllers;
use App\Models\{Registration,Invoice,Payment}; use Illuminate\Http\Request; use Illuminate\Support\Str;
class CustomerController extends Controller {
  function regForm(){ return view('customer.register'); }
  function regStore(Request $r){
    $d = $r->validate(['nik'=>'required|digits:16','phone'=>'required','ktp_address'=>'required','install_address'=>'required',
      'lat'=>'required|numeric','lng'=>'required|numeric','ktp_photo'=>'required|image|max:2048','agree'=>'accepted'],
      ['nik.digits'=>'NIK harus terdiri atas 16 digit.','ktp_photo.required'=>'Foto KTP wajib diisi.']);
    if (Invoice::where('user_id',auth()->id())->where('status','!=','Lunas')->exists())
      return back()->withErrors(['nik'=>'Anda masih memiliki tunggakan.']);
    $d['ktp_photo'] = $r->file('ktp_photo')->store('ktp','public');
    $reg = Registration::create(['user_id'=>auth()->id()] + collect($d)->except('agree')->all());
    return redirect()->route('daftar.sukses', $reg);
  }
  function regDone(Registration $reg){ abort_unless($reg->user_id===auth()->id(),403); return view('customer.done', compact('reg')); }
  function bills(){
    $u = auth()->user();
    return view('customer.bills', ['invoice'=>Invoice::where('user_id',$u->id)->where('status','!=','Lunas')->latest('due_date')->first(),
      'invoices'=>Invoice::where('user_id',$u->id)->latest('period')->get(),
      'contract'=>\App\Models\Contract::where('user_id',$u->id)->latest()->first()]);
  }
  function pay(Request $r, Invoice $invoice){
    abort_unless($invoice->user_id===auth()->id(),403);
    $p = Payment::create(['invoice_id'=>$invoice->id,'trx_number'=>'TRX-'.strtoupper(Str::random(12)),'method'=>$r->input('method','QRIS'),'amount'=>$invoice->amount]);
    return view('customer.pay', compact('p','invoice'));
  }
  function payResult(Request $r, Payment $payment){
    $ok = $r->input('hasil')==='berhasil';
    $payment->update(['status'=>$ok?'Berhasil':'Gagal','paid_at'=>$ok?now():null]);
    if ($ok) $payment->invoice->update(['status'=>'Lunas']);
    return view('customer.receipt', ['p'=>$payment->fresh('invoice')]);
  }
}
