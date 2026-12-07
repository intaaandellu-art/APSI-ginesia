<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Registration extends Model { protected $guarded=[]; protected $casts=['feasibility_data'=>'array'];
  function user(){return $this->belongsTo(User::class);} function reports(){return $this->hasMany(InstallReport::class);} }
