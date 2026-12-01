<?php
namespace App\Services;
use App\Models\{Lead,EmailDelivery};
use App\Jobs\SendAutomationEmail;
class EmailAutomation {
 public function enqueue(Lead $lead,string $kind): void {
  if (!config('selyno.email_automation')) return;
  $due=$kind==='followup'?$lead->next_follow_up_at:null;
  if ($kind==='followup' && !$due) return;
  $key=hash('sha256', $lead->id.'|'.$kind.'|'.($due?->toISOString()??''));
  $delivery=EmailDelivery::firstOrCreate(['dedupe_key'=>$key],['lead_id'=>$lead->id,'kind'=>$kind,'scheduled_for'=>$due]);
  if ($delivery->status==='pending') SendAutomationEmail::dispatch($delivery->id);
 }
}
