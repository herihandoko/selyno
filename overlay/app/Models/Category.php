<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model { protected $fillable = ['name', 'slug', 'name_id']; protected $casts = []; public function products() { return $this->hasMany(Product::class); }  }
