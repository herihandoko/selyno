<?php
namespace App\Observers;
use App\Models\{Product,Article,Page};
use App\Services\IndexNow;
use Illuminate\Database\Eloquent\Model;
class SearchContentObserver {
 public function created(Model $m): void {$this->capture($m,false);}
 public function updated(Model $m): void {$this->capture($m,true);}
 public function deleted(Model $m): void {$this->capture($m,true);}
 private function capture(Model $m,bool $old): void {
  if (!config('selyno.indexnow_enabled') || !config('selyno.indexable')) return;
  $service=app(IndexNow::class);
  foreach([false,true] as $previous){
   if ($previous && !$old) continue;
   $status=$previous?$m->getOriginal('status'):$m->status;
   $date=$previous?$m->getOriginal('published_at'):$m->published_at;
   if ($status!=='published' || ($date && \Illuminate\Support\Carbon::parse($date)->isFuture())) continue;
   $slug=$previous?$m->getOriginal('slug'):$m->slug;
   $path=match(true){$m instanceof Product=>'/products/'.$slug,$m instanceof Article=>'/blog/'.$slug,$m instanceof Page && in_array($slug,['about','privacy-policy','terms'],true)=>'/'.$slug,default=>null};
   if (!$path) continue;
   foreach(['en','id'] as $locale){$service->record('/'.$locale.$path);$service->record('/'.$locale);if($m instanceof Product)$service->record('/'.$locale.'/products');if($m instanceof Article)$service->record('/'.$locale.'/blog');}
  }
 }
}
