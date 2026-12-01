<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
class IndexNow {
 public function origin(): string {return rtrim((string)config('app.url'),'/');}
 public function key(): string {return (string)config('selyno.indexnow_key');}
 public function ready(): bool {return config('selyno.indexable') && config('selyno.indexnow_enabled') && preg_match('/^[a-zA-Z0-9-]{8,128}$/D',$this->key()) && preg_match('~^https://[a-zA-Z0-9.-]+$~D',$this->origin());}
 public function record(string $path): void {
  if (!preg_match('~^/(en|id)(?:/(?:products|blog)(?:/[a-z0-9-]+)?|/(?:about|privacy-policy|terms|contact))?$~D',$path)) return;
  DB::table('indexnow_submissions')->upsert([['path'=>$path,'revision'=>(string)Str::uuid(),'created_at'=>now(),'updated_at'=>now()]],['path'],['revision','updated_at']);
 }
 public function flush(): int {
  if (!$this->ready()) return 0;
  $rows=DB::table('indexnow_submissions')->orderBy('updated_at')->limit(100)->get();
  if ($rows->isEmpty()) return 0;
  $origin=$this->origin();
  $response=Http::connectTimeout(5)->timeout(15)->post('https://api.indexnow.org/indexnow',['host'=>parse_url($origin,PHP_URL_HOST),'key'=>$this->key(),'keyLocation'=>$origin.'/'.$this->key().'.txt','urlList'=>$rows->map(fn($r)=>$origin.$r->path)->all()]);
  if (!in_array($response->status(),[200,202],true)) throw new \RuntimeException('IndexNow HTTP '.$response->status());
  foreach($rows as $row) DB::table('indexnow_submissions')->where('id',$row->id)->where('revision',$row->revision)->delete();
  return $rows->count();
 }
}
