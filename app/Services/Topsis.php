<?php
namespace App\Services;
// Kriteria sesuai desain: bobot & jenis; skala 1-5, normalisasi x/5.
class Topsis {
  const W = ['jarak'=>[0.40,'cost'],'kabel'=>[0.25,'benefit'],'listrik'=>[0.20,'benefit'],'padat'=>[0.15,'cost']];
  static function jarakSkor(float $m): int { return $m<=100?1:($m<=200?2:($m<=300?3:($m<=400?4:5))); }
  static function hitung(float $jarakM, int $kabel, int $listrik, int $padat): array {
    $x = ['jarak'=>self::jarakSkor($jarakM),'kabel'=>$kabel,'listrik'=>$listrik,'padat'=>$padat];
    $dp = $dn = 0; $rows = [];
    foreach (self::W as $k=>[$w,$type]) {
      $v = $w*$x[$k]/5; $lo=$w*1/5; $hi=$w*5/5;
      $ip = $type==='benefit' ? $hi : $lo; $in = $type==='benefit' ? $lo : $hi;
      $dp += ($v-$ip)**2; $dn += ($v-$in)**2;
      $rows[] = compact('k','type','w','v','ip','in') + ['nilai'=>$x[$k]];
    }
    $dp = sqrt($dp); $dn = sqrt($dn); $c = ($dp+$dn)>0 ? $dn/($dp+$dn) : 0;
    return ['c'=>round($c,3),'dplus'=>round($dp,3),'dminus'=>round($dn,3),'rows'=>$rows,
            'layak'=> $c>=0.50 && $jarakM<=300];
  }
}
