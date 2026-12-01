<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Article extends Model { protected $fillable = ['slug', 'title_en', 'title_id', 'body_en', 'body_id', 'status', 'seo_title_en', 'seo_title_id', 'seo_description_en', 'seo_description_id','published_at','featured_image','og_image','blog_category_id','author_id','excerpt_en','excerpt_id']; protected $casts = ['published_at'=>'datetime'];
 public function scopePublished($query) { return $query->where('status','published')->where(fn($q)=>$q->whereNull('published_at')->orWhere('published_at','<=',now())); }
 public function category(){return $this->belongsTo(BlogCategory::class,'blog_category_id');}
 public function author(){return $this->belongsTo(User::class,'author_id');}
 public function tags(){return $this->belongsToMany(BlogTag::class);}
 public function relatedArticles(){return static::published()->whereKeyNot($this->getKey())->where('blog_category_id',$this->blog_category_id)->whereNotNull('blog_category_id')->latest('published_at')->limit(3);}
  }
