<?php
namespace App\Http\Controllers;
use App\Models\{Registration,Contract,Invoice,InstallReport,User}; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class AdminController extends Controller {
  function regs(){ return view('admin.regs', ['regs'=>Registration::with('user')->latest()->get()]); }
  function regShow(Registration $reg){ return view('admin.reg', compact('reg')); }
  function regUpdate(Request $r, Registration $reg){
    $r->validate(['status'=>'required|in:Menunggu,Disetujui,Ditolak']);
    $was = $reg->status; $reg->update(['status'=>$r->status]);
    if ($r->status==='Disetujui' && $was!=='Disetujui') { // kontrak + tagihan pertama otomatis
      $c = Contract::create(['user_id'=>$reg->user_id,'registration_id'=>$reg->id,'start_date'=>now(),'end_date'=>now()->addYear()]);
      Invoice::create(['user_id'=>$reg->user_id,'contract_id'=>$c->id,'period'=>now()->format('Y-m'),'amount'=>200000,'due_date'=>now()->day(10)->addMonth()]);
    }
    return redirect()->route('admin.regs');
  }
  function reports(Request $r){
    $q = InstallReport::with('registration.user','technician')
      ->when($r->from, fn($x)=>$x->whereDate('report_date','>=',$r->from))->when($r->to, fn($x)=>$x->whereDate('report_date','<=',$r->to));
    if ($r->has('csv')) {
      return response()->streamDownload(function() use ($q){ $o=fopen('php://output','w'); fputcsv($o,['Tanggal','Pelanggan','Teknisi','Status','Isi laporan']);
        foreach ($q->get() as $x) fputcsv($o,[$x->report_date,$x->registration->user->name,$x->technician->name,$x->registration->status,$x->content]); fclose($o); }, 'rekap-laporan.csv');
    }
    return view('admin.reports', ['rows'=>$q->get(),'from'=>$r->from,'to'=>$r->to]);
  }
  function contracts(){ return view('admin.contracts', ['rows'=>Contract::with('user')->where('status','Aktif')->whereDate('end_date','<=',now()->addDays(60))->get()]); }
  function contract(Contract $contract){ return view('admin.contract', ['c'=>$contract->load('user','invoices')]); }
  function decide(Request $r, Contract $contract){
    if ($r->keputusan==='perpanjang') { $contract->update(['end_date'=>$contract->end_date->addMonths(12)]);
      $hp = Registration::where('user_id',$contract->user_id)->latest()->value('phone');
      \App\Services\WhatsApp::kirim($hp,"Halo {$contract->user->name}, kontrak Wi-Fi Ginesia Anda diperpanjang 12 bulan hingga {$contract->end_date->translatedFormat('d F Y')}. Terima kasih.");
    } else $contract->update(['status'=>'Tidak diperpanjang']);
    return redirect()->route('admin.contracts');
  }
  function users(){ return view('admin.users', ['users'=>User::orderBy('role')->get()]); }
  function userForm(){ return view('admin.user_form'); }
  function userStore(Request $r){
    $d = $r->validate(['name'=>'required','email'=>'required|email|unique:users','password'=>'required|min:8','role'=>'required|in:pelanggan,teknisi,admin,superadmin','phone'=>'nullable','work_area'=>'nullable']);
    $d['password']=Hash::make($d['password']); User::create($d); return redirect()->route('admin.users');
  }
  function userEdit(User $user){ return view('admin.user_edit', compact('user')); }
  function userUpdate(Request $r, User $user){
    $d = $r->validate(['name'=>'required','email'=>'required|email|unique:users,email,'.$user->id,'password'=>'nullable|min:8','role'=>'required|in:pelanggan,teknisi,admin,superadmin','phone'=>'nullable','work_area'=>'nullable']);
    abort_if($user->id===auth()->id() && $d['role']!=='superadmin', 422, 'Tidak dapat menurunkan peran akun sendiri.');
    if (empty($d['password'])) unset($d['password']); else $d['password']=Hash::make($d['password']);
    $user->update($d); return redirect()->route('admin.users');
  }
}
