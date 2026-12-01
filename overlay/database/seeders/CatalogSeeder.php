<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{Category,Product};
class CatalogSeeder extends Seeder { public function run(): void {
 foreach(json_decode(file_get_contents(resource_path('data/selyno-products.json')),true,512,JSON_THROW_ON_ERROR) as $slug=>$p){
 $category=Category::firstOrCreate(['slug'=>$p['category']],['name'=>ucfirst($p['category']),'name_id'=>ucfirst($p['category'])]);
 Product::firstOrCreate(['slug'=>$slug],['category_id'=>$category->id,'name'=>$p['name'],'title_en'=>$p['name'],'title_id'=>$p['name'],'description_en'=>$p['description'],'description_id'=>$p['description_id'],'status'=>'draft']);
 }
}}
