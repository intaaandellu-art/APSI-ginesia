<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Contract extends Model { protected $guarded=[]; protected $casts=['start_date'=>'date','end_date'=>'date'];
  function user(){return $this->belongsTo(User::class);} function invoices(){return $this->hasMany(Invoice::class);} }
