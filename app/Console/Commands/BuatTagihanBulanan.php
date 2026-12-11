<?php
namespace App\Console\Commands;
use Illuminate\Console\Command; use App\Models\{Kontrak,Tagihan};
class BuatTagihanBulanan extends Command {
  protected $signature='ginesia:tagihan'; protected $description='Buat tagihan bulan berjalan untuk kontrak aktif';
  function handle(): int {
    $p = now()->format('Y-m'); $n = 0;
    Kontrak::where('status_kontrak','Aktif')->whereDate('tanggal_berakhir','>=',now()->toDateString())->each(function ($k) use ($p, &$n) {
      if (!Tagihan::where('id_kontrak',$k->id_kontrak)->where('periode',$p)->exists()) {
        Tagihan::create(['id_kontrak'=>$k->id_kontrak,'periode'=>$p,'jumlah'=>200000,'jatuh_tempo'=>now()->day(10)->toDateString(),'status_tagihan'=>'Belum dibayar']); $n++; }
    });
    $this->info("$n tagihan dibuat untuk $p"); return 0;
  }
}
