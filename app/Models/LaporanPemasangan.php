<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LaporanPemasangan extends Model {
  protected $table='laporan_pemasangan'; protected $primaryKey='id_laporan'; protected $guarded=[];
  protected $casts=['tanggal_laporan'=>'date'];
  function pemasangan(){return $this->belongsTo(Pemasangan::class,'id_pemasangan','id_pemasangan');}
}
