<?php
namespace App\Console\Commands;
use Illuminate\Console\Command; use App\Models\{Invoice,Registration}; use App\Services\WhatsApp;
class KirimPengingat extends Command {
  protected $signature='ginesia:pengingat'; protected $description='Kirim pengingat WhatsApp tagihan jatuh tempo <= 3 hari atau terlambat';
  function handle(): int {
    $n = 0;
    Invoice::with('user')->where('status','!=','Lunas')->whereDate('due_date','<=',now()->addDays(3))
      ->where(fn($q)=>$q->whereNull('reminder_sent_at')->orWhere('reminder_sent_at','<',now()->subDays(3)->toDateTimeString()))
      ->each(function($i) use (&$n){
        $hp = Registration::where('user_id',$i->user_id)->latest()->value('phone') ?? $i->user->phone;
        $pesan = "Halo {$i->user->name}, tagihan Wi-Fi Ginesia periode {$i->period} sebesar Rp ".number_format($i->amount,0,',','.')
               ." jatuh tempo {$i->due_date->translatedFormat('d F Y')}. Bayar di: ".url('/tagihan');
        if (WhatsApp::kirim($hp,$pesan)) { $i->update(['reminder_sent_at'=>now()->toDateTimeString()]); $n++; }
      });
    $this->info("$n pengingat terkirim"); return 0;
  }
}
