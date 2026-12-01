<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SeoRedirect extends Model { protected $fillable = ['source_path','target_path','status_code','enabled']; protected $casts = ['enabled'=>'boolean','status_code'=>'integer']; }
