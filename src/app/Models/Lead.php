<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lead extends Model { protected $fillable = ['locale','product_id', 'email', 'whatsapp', 'consented_at', 'status', 'notes','utm_source','utm_medium','utm_campaign','first_touch','last_touch','deal_value','deal_currency','next_follow_up_at','lost_reason']; protected $casts = ['consented_at' => 'datetime', 'notified_at'=>'datetime','first_touch'=>'array','last_touch'=>'array','deal_value'=>'decimal:2','first_contacted_at'=>'datetime','converted_at'=>'datetime','next_follow_up_at'=>'datetime']; public function product() { return $this->belongsTo(Product::class); }  public function followUps(){return $this->hasMany(LeadFollowUp::class);}
 protected static function booted(): void {
  static::saving(function(self $lead){
   if (!in_array($lead->status,['new','contacted','negotiation','converted','closed'],true)) throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'Invalid status.']);
   if ($lead->status==='converted' && ($lead->deal_value===null || $lead->deal_value<0)) throw \Illuminate\Validation\ValidationException::withMessages(['deal_value'=>'Enter agreed deal value.']);
   if ($lead->status==='closed' && !trim((string)$lead->lost_reason)) throw \Illuminate\Validation\ValidationException::withMessages(['lost_reason'=>'Enter closing reason.']);
   if (in_array($lead->status,['contacted','negotiation','converted'],true) && !$lead->first_contacted_at) $lead->first_contacted_at=now();
   if ($lead->isDirty('status')) $lead->converted_at=$lead->status==='converted'?now():null;
   if (in_array($lead->status,['converted','closed'],true)) $lead->next_follow_up_at=null;
   if ($lead->status!=='closed') $lead->lost_reason=null;
  });
 }
}
