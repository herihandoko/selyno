<?php
namespace App\Services;
use Illuminate\Http\Request;
class LeadAttribution {
 public const FIELDS=['utm_source','utm_medium','utm_campaign','utm_content','utm_term'];
 public function record(Request $request,array $data): void {
  $touch=[];
  foreach(self::FIELDS as $field){$v=$data[$field]??null; if(is_string($v)&&preg_match('/^[a-zA-Z0-9][a-zA-Z0-9 _.-]{0,99}$/D',$v)) $touch[$field]=strtolower(trim($v));}
  $host=$data['referrer']??null;
  if(is_string($host)&&strlen($host)<=253&&filter_var($host,FILTER_VALIDATE_DOMAIN,FILTER_FLAG_HOSTNAME)&&strtolower($host)!==strtolower($request->getHost())) $touch['referrer_host']=strtolower($host);
  $page=$data['page']??'';
  if(!preg_match('~^/(en|id)(?:/(?:products|demo|blog)(?:/[a-z0-9-]+)?|/(?:about|contact|privacy-policy|terms))?/?$~D',$page)) return;
  $touch['landing_page']=$page;
  $touch['captured_at']=now()->toIso8601String();
  $old=$request->session()->get('lead_attribution',[]);
  if(!isset($old['first'])) $old=['first'=>$touch,'last'=>$touch];
  elseif(isset($touch['utm_source'])||isset($touch['referrer_host'])) $old['last']=$touch;
  $request->session()->put('lead_attribution',$old);
 }
 public function snapshot(Request $request): array {
  $data=$request->session()->get('lead_attribution',[]);
  return ['first_touch'=>$data['first']??null,'last_touch'=>$data['last']??null,'utm_source'=>$data['last']['utm_source']??null,'utm_medium'=>$data['last']['utm_medium']??null,'utm_campaign'=>$data['last']['utm_campaign']??null];
 }
}
