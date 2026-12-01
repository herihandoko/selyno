<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Page extends Model { protected $fillable = ['slug', 'title_en', 'title_id', 'body_en', 'body_id', 'status', 'seo_title_en', 'seo_title_id', 'seo_description_en', 'seo_description_id','published_at','featured_image','og_image']; protected $casts = ['published_at'=>'datetime'];
 public function scopePublished($query) { return $query->where('status','published')->where(fn($q)=>$q->whereNull('published_at')->orWhere('published_at','<=',now())); }
  }
