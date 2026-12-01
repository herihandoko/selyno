<?php
namespace App\Jobs;
use App\Models\{Lead,EmailDelivery,WebsiteConfig};
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\{Cache,Mail,Log};
class SendAutomationEmail implements ShouldQueue, \Illuminate\Contracts\Queue\ShouldBeUnique {
 use Queueable;
 public int $uniqueFor=600;
 public function uniqueId(): string {return (string)$this->deliveryId;}
 public int $tries=3;
 public array $backoff=[60,300,900];
 public function __construct(public int $deliveryId){}
 public function handle(): void {
  if (!config('selyno.email_automation')) return;
  Cache::lock('email-delivery:'.$this->deliveryId,120)->block(5,function(){
   $d=EmailDelivery::find($this->deliveryId); if (!$d || $d->status!=='pending') return;
   $lead=Lead::find($d->lead_id); if (!$lead) return;
   if ($d->kind==='followup' && (in_array($lead->status,['converted','closed'],true)||!$lead->next_follow_up_at||!$d->scheduled_for||!$lead->next_follow_up_at->equalTo($d->scheduled_for))) {$d->update(['status'=>'cancelled']);return;}
   $admin=WebsiteConfig::find(1)?->notification_email;
   $recipient=$d->kind==='confirmation'?$lead->email:$admin;
   if (!filter_var($recipient,FILTER_VALIDATE_EMAIL)) throw new \RuntimeException('Invalid mail recipient configuration');
   $id=$lead->locale==='id';
   [$subject,$body]=match($d->kind){
    'confirmation'=>$id?['SELYNO Labs — Inquiry diterima','Terima kasih atas ketertarikan Anda. Tim kami akan menghubungi Anda mengenai inquiry ini.']:['SELYNO Labs — Inquiry received','Thank you for your interest. Our team will contact you about your inquiry.'],
    'followup'=>['SELYNO Labs — Follow-up due','Follow-up is due for lead #'.$lead->id.'. Open the CMS: '.url('/admin/leads')],
    default=>throw new \RuntimeException('Unsupported email kind')};
   $allowed=Cache::lock('selyno-mail-quota-lock',10)->block(5,function(){ $key='selyno-mail-quota:'.now('UTC')->format('Y-m-d');$count=(int)Cache::get($key,0);if($count>=max(0,(int)config('selyno.email_daily_limit')))return false;Cache::put($key,$count+1,now('UTC')->addDays(2));return true;});
   if (!$allowed) return; // scheduler retries pending deliveries next day
   $d->increment('attempts');
   Mail::raw($body,fn($m)=>$m->to($recipient)->subject($subject));
   $d->update(['status'=>'sent','sent_at'=>now()]);
  });
 }
 public function failed(?\Throwable $e):void {EmailDelivery::whereKey($this->deliveryId)->where('status','pending')->update(['status'=>'failed']);Log::warning('Automation email failed',['delivery_id'=>$this->deliveryId]);}
}
