<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pelanggan extends Model {
  protected $table='pelanggan'; protected $primaryKey='id_pelanggan'; protected $guarded=[];
  function pengguna(){return $this->belongsTo(User::class,'id_pengguna','id_pengguna');}
  function pendaftaran(){return $this->hasMany(Pendaftaran::class,'id_pelanggan','id_pelanggan');}
  function kontrak(){return $this->hasMany(Kontrak::class,'id_pelanggan','id_pelanggan');}
  function tagihan(){return $this->hasManyThrough(Tagihan::class,Kontrak::class,'id_pelanggan','id_kontrak','id_pelanggan','id_kontrak');}
}
