<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
// Model untuk tabel Pengguna
class User extends Authenticatable {
  protected $table='pengguna'; protected $primaryKey='id_pengguna';
  protected $fillable=['nama','email','kata_sandi','peran']; protected $hidden=['kata_sandi'];
  public function getAuthPassword(){ return $this->kata_sandi; }
  public function getRememberTokenName(){ return ''; }
  function pelanggan(){return $this->hasOne(Pelanggan::class,'id_pengguna','id_pengguna');}
  function teknisi(){return $this->hasOne(Teknisi::class,'id_pengguna','id_pengguna');}
}
