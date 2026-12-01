<?php
namespace App\Http\Controllers;
use App\Models\Lead;
use App\Services\PublicContent;
use App\Jobs\NotifyLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class LeadSubmissionController extends Controller {
 public function store(Request $request,string $locale,string $slug,PublicContent $content) {
  app()->setLocale($locale);
  $product=$content->product($slug);
  abort_unless($product->inquiry_enabled,404);
  $request->merge(['whatsapp'=>preg_replace('/[\s()-]+/','',(string)$request->input('whatsapp',''))]);
  $data=$request->validate(['email'=>'required|string|email:rfc|max:254','whatsapp'=>['required','string','regex:/^\+[1-9][0-9]{7,14}$/'],'consent'=>'accepted','website'=>'prohibited'],[],['consent'=>$locale==='id'?'persetujuan':'consent']);
  $lead=DB::transaction(fn()=>Lead::create(['locale'=>$locale,'product_id'=>$product->id,'email'=>$data['email'],'whatsapp'=>$data['whatsapp'],'consented_at'=>now(),'status'=>'new'] + app(\App\Services\LeadAttribution::class)->snapshot($request)));
  try { NotifyLead::dispatch($lead->id); } catch (\Throwable $e) { Log::warning('Lead notification enqueue failed',['lead_id'=>$lead->id]); }
  try { app(\App\Services\EmailAutomation::class)->enqueue($lead,'confirmation'); } catch (\Throwable $e) { Log::warning('Confirmation enqueue failed',['lead_id'=>$lead->id]); }
  return redirect()->route('site.product',['locale'=>$locale,'slug'=>$slug])->with('lead_success',true);
 }
}
