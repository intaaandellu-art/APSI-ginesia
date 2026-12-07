<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InstallReport extends Model { protected $guarded=[]; function registration(){return $this->belongsTo(Registration::class);} function technician(){return $this->belongsTo(User::class,'technician_id');} }
