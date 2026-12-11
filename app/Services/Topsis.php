<?php
namespace App\Services;
// TOPSIS: bobot dan jenis kriteria dibaca dari tabel kriteria_kelayakan. Skala nilai 1-5 (jarak dikonversi), normalisasi x/5.
class Topsis {
  static function jarakSkor(float $m): int { return $m<=100?1:($m<=200?2:($m<=300?3:($m<=400?4:5))); }
  static function isJarak($k): bool { return stripos($k->nama_kriteria,'jarak')===0; }
  static function hitung($kriteria, array $nilai): array {
    $dp=0; $dn=0; $rows=[]; $jarak=null;
    foreach ($kriteria as $k) {
      $in=(float)($nilai[$k->id_kriteria] ?? 0);
      if (self::isJarak($k)) { $jarak=$in; $x=self::jarakSkor($in); } else { $x=(int)round($in); }
      $w=(float)$k->bobot; $benefit=strtolower($k->jenis)==='benefit';
      $v=$w*$x/5; $lo=$w/5; $hi=$w; $ip=$benefit?$hi:$lo; $ing=$benefit?$lo:$hi;
      $dp+=($v-$ip)**2; $dn+=($v-$ing)**2;
      $rows[]=['nama'=>$k->nama_kriteria,'jenis'=>$k->jenis,'bobot'=>$w,'nilai'=>$x,'v'=>$v,'ip'=>$ip,'in'=>$ing];
    }
    $dp=sqrt($dp); $dn=sqrt($dn); $c=($dp+$dn)>0 ? $dn/($dp+$dn) : 0;
    return ['c'=>round($c,3),'dplus'=>round($dp,3),'dminus'=>round($dn,3),'rows'=>$rows,'jarak'=>$jarak,
            'layak'=>$c>=0.50 && ($jarak===null || $jarak<=300)];
  }
}
