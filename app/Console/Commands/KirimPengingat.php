<?php
namespace App\Console\Commands;
use Illuminate\Console\Command; use App\Models\{Tagihan,PengingatPembayaran}; use App\Services\WhatsApp;
class KirimPengingat extends Command {
  protected $signature='ginesia:pengingat'; protected $description='Kirim pengingat WhatsApp untuk tagihan jatuh tempo dalam 3 hari atau terlambat';
  function handle(): int {
    $n = 0;
    Tagihan::with('kontrak.pelanggan.pengguna')->where('status_tagihan','!=','Lunas')->whereDate('jatuh_tempo','<=',now()->addDays(3)->toDateString())->each(function ($t) use (&$n) {
      $baru = PengingatPembayaran::where('id_tagihan',$t->id_tagihan)->where('status_kirim','Terkirim')->whereDate('tanggal_kirim','>',now()->subDays(3)->toDateString())->exists();
      if ($baru) return;
      $pel = $t->kontrak->pelanggan;
      $pesan = "Halo {$pel->pengguna->nama}, tagihan Wi-Fi Ginesia periode {$t->periode} sebesar Rp ".number_format((float)$t->jumlah,0,',','.')." jatuh tempo {$t->jatuh_tempo->translatedFormat('d F Y')}. Bayar di: ".url('/tagihan');
      $ok = WhatsApp::kirim($pel->nomor_hp, $pesan);
      PengingatPembayaran::create(['id_tagihan'=>$t->id_tagihan,'tanggal_kirim'=>now()->toDateString(),'saluran'=>'WhatsApp','status_kirim'=>$ok?'Terkirim':'Gagal']);
      if ($ok) $n++;
    });
    $this->info("$n pengingat terkirim"); return 0;
  }
}
