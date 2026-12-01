<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EmailDelivery extends Model {protected $fillable=['lead_id','kind','dedupe_key','status','attempts','sent_at','scheduled_for'];protected $casts=['sent_at'=>'datetime','scheduled_for'=>'datetime'];}
