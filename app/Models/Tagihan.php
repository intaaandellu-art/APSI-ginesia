<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Tagihan extends Model {
  protected $table='tagihan'; protected $primaryKey='id_tagihan'; protected $guarded=[];
  protected $casts=['jatuh_tempo'=>'date'];
  function kontrak(){return $this->belongsTo(Kontrak::class,'id_kontrak','id_kontrak');}
  function pembayaran(){return $this->hasMany(Pembayaran::class,'id_tagihan','id_tagihan');}
  function pengingat(){return $this->hasMany(PengingatPembayaran::class,'id_tagihan','id_tagihan');}
}
