<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model {
 protected $fillable=['user_id','subject_type','subject_id','event','changed_fields'];
 protected $casts=['changed_fields'=>'array'];
 public function user(){return $this->belongsTo(User::class);}
}
