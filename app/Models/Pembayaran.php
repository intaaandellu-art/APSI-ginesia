<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pembayaran extends Model {
  protected $table='pembayaran'; protected $primaryKey='id_pembayaran'; protected $guarded=[];
  protected $casts=['tanggal_bayar'=>'date'];
  function tagihan(){return $this->belongsTo(Tagihan::class,'id_tagihan','id_tagihan');}
}
