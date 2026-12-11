<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kontrak extends Model {
  protected $table='kontrak'; protected $primaryKey='id_kontrak'; protected $guarded=[];
  protected $casts=['tanggal_mulai'=>'date','tanggal_berakhir'=>'date'];
  function pelanggan(){return $this->belongsTo(Pelanggan::class,'id_pelanggan','id_pelanggan');}
  function tagihan(){return $this->hasMany(Tagihan::class,'id_kontrak','id_kontrak');}
}
