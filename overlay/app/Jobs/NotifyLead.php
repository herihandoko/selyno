<?php
namespace App\Jobs;
use App\Models\{Lead,WebsiteConfig};
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
class NotifyLead implements ShouldQueue {
 use Queueable;
 public int $tries=3;
 public array $backoff=[30,120,300];
 public function __construct(public int $leadId) {}
 public function handle(): void {
  $lead=Lead::find($this->leadId);
  if (!$lead || $lead->notified_at) return;
  $recipient=WebsiteConfig::find(1)?->notification_email;
  if (!filter_var($recipient,FILTER_VALIDATE_EMAIL)) throw new \RuntimeException('Lead notification recipient not configured');
  Mail::raw('A new product inquiry is available in the CMS. Lead #'.$lead->id."\n".url('/admin/leads'),fn($message)=>$message->to($recipient)->subject('SELYNO Labs — New product inquiry'));
  $lead->forceFill(['notified_at'=>now()])->saveQuietly();
 }
 public function failed(?\Throwable $exception): void { Log::warning('Lead notification failed',['lead_id'=>$this->leadId]); }
}
