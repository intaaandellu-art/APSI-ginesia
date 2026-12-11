<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pendaftaran extends Model {
  protected $table='pendaftaran'; protected $primaryKey='id_pendaftaran'; protected $guarded=[];
  protected $casts=['tanggal_daftar'=>'date'];
  function pelanggan(){return $this->belongsTo(Pelanggan::class,'id_pelanggan','id_pelanggan');}
  function pemasangan(){return $this->hasOne(Pemasangan::class,'id_pendaftaran','id_pendaftaran');}
  function penilaian(){return $this->hasOne(PenilaianKelayakan::class,'id_pendaftaran','id_pendaftaran');}
}
