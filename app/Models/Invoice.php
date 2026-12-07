<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model { protected $guarded=[]; protected $casts=['due_date'=>'date'];
  function contract(){return $this->belongsTo(Contract::class);} function payments(){return $this->hasMany(Payment::class);} }
