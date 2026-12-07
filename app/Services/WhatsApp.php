<?php
namespace App\Services;
use Illuminate\Support\Facades\{Http,Log};
// Gateway: Fonnte (https://fonnte.com). Ganti URL/header bila memakai penyedia lain.
class WhatsApp {
  static function kirim(?string $nomor, string $pesan): bool {
    if (!$nomor || !config('services.whatsapp.token')) { Log::info("WA (dilewati) {$nomor}: {$pesan}"); return false; }
    $nomor = preg_replace('/^0/', '62', preg_replace('/\D/', '', $nomor));
    try {
      $r = Http::withHeaders(['Authorization'=>config('services.whatsapp.token')])
        ->asForm()->post('https://api.fonnte.com/send', ['target'=>$nomor,'message'=>$pesan]);
      return $r->successful() && ($r->json('status') ?? true);
    } catch (\Throwable $e) { Log::error('WA gagal: '.$e->getMessage()); return false; }
  }
}
