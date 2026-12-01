<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class NavigationItem extends Model { protected $fillable = ['location','label_en','label_id','url','sort_order','enabled']; protected $casts = ['enabled'=>'boolean','sort_order'=>'integer']; }
