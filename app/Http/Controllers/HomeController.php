<?php
namespace App\Http\Controllers;
use App\Models\{Registration,Invoice,Contract,User};
class HomeController extends Controller {
  function __invoke(){
    $u = auth()->user();
    switch ($u->role) {
      case 'pelanggan':
        return view('customer.home', ['reg'=>Registration::where('user_id',$u->id)->latest()->first(),
          'invoice'=>Invoice::where('user_id',$u->id)->where('status','!=','Lunas')->latest('due_date')->first(),
          'contract'=>Contract::where('user_id',$u->id)->latest()->first(),
          'invoices'=>Invoice::where('user_id',$u->id)->latest('period')->take(3)->get()]);
      case 'teknisi':
        return view('tech.home', ['wait'=>Registration::where('status','Disetujui')->orWhere('status','Menunggu')->count(),
          'doing'=>Registration::where('status','Dikerjakan')->count(),'done'=>Registration::where('status','Selesai')->count(),
          'regs'=>Registration::with('user')->latest()->get()]);
      default:
        return view('admin.home', ['pending'=>Registration::where('status','Menunggu')->count(),
          'expiring'=>Contract::where('status','Aktif')->whereDate('end_date','<=',now()->addDays(60))->count(),
          'reports'=>\App\Models\InstallReport::whereMonth('report_date',now()->month)->count(),
          'users'=>User::count(),'regs'=>Registration::with('user')->latest()->get()]);
    }
  }
}
