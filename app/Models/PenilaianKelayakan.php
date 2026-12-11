<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PenilaianKelayakan extends Model {
  protected $table='penilaian_kelayakan'; protected $primaryKey='id_penilaian'; protected $guarded=[];
  protected $casts=['tanggal_penilaian'=>'date'];
  function pendaftaran(){return $this->belongsTo(Pendaftaran::class,'id_pendaftaran','id_pendaftaran');}
  function detail(){return $this->hasMany(DetailPenilaian::class,'id_penilaian','id_penilaian');}
}
