<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Services\LeadAttribution;
class AttributionController extends Controller {
 public function store(Request $request,LeadAttribution $service) {
  $data=$request->validate(['allowed'=>'required|boolean','page'=>'nullable|string|max:255','referrer'=>'nullable|string|max:253', 'utm_source'=>'nullable|string|max:100','utm_medium'=>'nullable|string|max:100','utm_campaign'=>'nullable|string|max:100','utm_content'=>'nullable|string|max:100','utm_term'=>'nullable|string|max:100']);
  if(!$data['allowed']){$request->session()->forget('lead_attribution');return response()->noContent();}
  $service->record($request,$data);
  return response()->noContent();
 }
}
