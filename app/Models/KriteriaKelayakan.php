<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class KriteriaKelayakan extends Model {
  protected $table='kriteria_kelayakan'; protected $primaryKey='id_kriteria'; protected $guarded=[];
  function detail(){return $this->hasMany(DetailPenilaian::class,'id_kriteria','id_kriteria');}
}
