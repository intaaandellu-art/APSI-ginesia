<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Teknisi extends Model {
  protected $table='teknisi'; protected $primaryKey='id_teknisi'; protected $guarded=[];
  function pengguna(){return $this->belongsTo(User::class,'id_pengguna','id_pengguna');}
  function pemasangan(){return $this->hasMany(Pemasangan::class,'id_teknisi','id_teknisi');}
}
