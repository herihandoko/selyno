<?php
namespace App\Services;
use Illuminate\Support\Facades\{DB,Redis,Cache,Queue};
class SystemHealth {
 public function readiness(): array {
  $checks=['database'=>fn()=> (bool) DB::select('SELECT 1'),'redis'=>function(){Redis::connection()->ping();return true;},'storage'=>fn()=>is_writable(storage_path('logs')) && is_writable(base_path('bootstrap/cache'))];
  $result=[];foreach($checks as $name=>$check){$start=hrtime(true);try{$ok=$check();}catch(\Throwable){$ok=false;}$result[$name]=['ok'=>$ok,'ms'=>round((hrtime(true)-$start)/1e6,1)];}return $result;
 }
 public function snapshot(): array {
  $result=$this->readiness();
  foreach(['scheduler','queue'] as $name){try{$stamp=Cache::get('selyno:heartbeat:'.$name);$age=is_numeric($stamp)?max(0,time()-(int)$stamp):null;$result[$name]=['ok'=>$age!==null && $age<=900,'age_seconds'=>$age];}catch(\Throwable){$result[$name]=['ok'=>false,'age_seconds'=>null];}}
  $metrics=[];foreach(['queue_size'=>fn()=>Queue::connection('redis')->size(config('queue.connections.redis.queue','default')),'failed_jobs'=>fn()=>DB::table('failed_jobs')->count(),'disk_free_bytes'=>fn()=>disk_free_space(storage_path()),'email_pending'=>fn()=>DB::table('email_deliveries')->where('status','pending')->count(),'indexnow_pending'=>fn()=>DB::table('indexnow_submissions')->count()] as $name=>$fn){try{$metrics[$name]=$fn();}catch(\Throwable){$metrics[$name]=null;}}
  return ['checks'=>$result,'metrics'=>$metrics,'checked_at'=>now()->toIso8601String()];
 }
}
