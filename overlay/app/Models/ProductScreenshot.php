<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProductScreenshot extends Model {
 protected $fillable=['media_asset_id','caption_en','caption_id','sort_order'];
 public function product(){ return $this->belongsTo(Product::class); }
 public function mediaAsset(){ return $this->belongsTo(MediaAsset::class); }
}
