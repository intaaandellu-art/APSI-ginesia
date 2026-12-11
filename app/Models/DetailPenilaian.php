<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DetailPenilaian extends Model {
  protected $table='detail_penilaian'; protected $primaryKey=null; public $incrementing=false; public $timestamps=false; protected $guarded=[];
  function kriteria(){return $this->belongsTo(KriteriaKelayakan::class,'id_kriteria','id_kriteria');}
}
