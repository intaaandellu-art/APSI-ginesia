<?php
namespace App\Console\Commands;
use Illuminate\Console\Command; use App\Models\{Contract,Invoice};
class BuatTagihanBulanan extends Command {
  protected $signature='ginesia:tagihan'; protected $description='Buat tagihan bulan berjalan untuk kontrak aktif';
  function handle(): int {
    $p = now()->format('Y-m'); $n = 0;
    Contract::where('status','Aktif')->whereDate('end_date','>=',now())->each(function($c) use ($p,&$n){
      $ada = Invoice::where('contract_id',$c->id)->where('period',$p)->exists();
      if (!$ada) { Invoice::create(['user_id'=>$c->user_id,'contract_id'=>$c->id,'period'=>$p,'amount'=>200000,'due_date'=>now()->day(10)]); $n++; }
    });
    $this->info("$n tagihan dibuat untuk $p"); return 0;
  }
}
