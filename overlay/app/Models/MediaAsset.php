<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MediaAsset extends Model {
 protected $fillable=['name','path','alt_en','alt_id'];
 public function screenshots(){ return $this->hasMany(ProductScreenshot::class); }
}
