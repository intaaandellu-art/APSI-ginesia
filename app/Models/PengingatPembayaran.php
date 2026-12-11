<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PengingatPembayaran extends Model {
  protected $table='pengingat_pembayaran'; protected $primaryKey='id_pengingat'; protected $guarded=[];
  protected $casts=['tanggal_kirim'=>'date'];
  function tagihan(){return $this->belongsTo(Tagihan::class,'id_tagihan','id_tagihan');}
}
