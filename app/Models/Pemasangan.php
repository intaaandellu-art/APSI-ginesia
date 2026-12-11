<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pemasangan extends Model {
  protected $table='pemasangan'; protected $primaryKey='id_pemasangan'; protected $guarded=[];
  protected $casts=['tanggal_pemasangan'=>'date'];
  function pendaftaran(){return $this->belongsTo(Pendaftaran::class,'id_pendaftaran','id_pendaftaran');}
  function teknisi(){return $this->belongsTo(Teknisi::class,'id_teknisi','id_teknisi');}
  function laporan(){return $this->hasOne(LaporanPemasangan::class,'id_pemasangan','id_pemasangan');}
}
