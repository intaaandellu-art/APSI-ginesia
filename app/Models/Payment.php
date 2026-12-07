<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model { protected $guarded=[]; protected $casts=['paid_at'=>'datetime']; function invoice(){return $this->belongsTo(Invoice::class);} }
