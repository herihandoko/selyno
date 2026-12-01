<?php
namespace App\Services;
use App\Models\Lead;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
class BusinessReport {
 public function bounds(string $from,string $to): array {
  validator(['from'=>$from,'to'=>$to],['from'=>'required|date_format:Y-m-d','to'=>'required|date_format:Y-m-d|after_or_equal:from'])->validate();
  $start=CarbonImmutable::parse($from); $end=CarbonImmutable::parse($to)->addDay();
  abort_if($start->diffInDays($end)>366,422,'Maximum reporting period is 366 days.');
  return [$start,$end];
 }
 public function cohort(string $from,string $to) {[$a,$b]=$this->bounds($from,$to);return Lead::query()->where('created_at','>=',$a)->where('created_at','<',$b);}
 public function converted(string $from,string $to) {[$a,$b]=$this->bounds($from,$to);return Lead::query()->where('status','converted')->where('converted_at','>=',$a)->where('converted_at','<',$b);}
 public function report(string $from,string $to): array {
  $q=$this->cohort($from,$to);$won=$this->converted($from,$to);$open=Lead::whereIn('status',['new','contacted','negotiation']);
  $totals=fn($query)=>$query->whereNotNull('deal_value')->selectRaw('deal_currency, SUM(deal_value) as total, COUNT(*) as deals')->groupBy('deal_currency')->get();
  $group=fn($query,$field)=>$query->selectRaw("$field as label, COUNT(*) as total, SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted")->groupBy($field)->orderByDesc('total')->get();
  $names=\App\Models\Product::pluck('name','id');$count=(clone $q)->count();$converted=(clone $q)->where('status','converted')->count();
  return ['count'=>$count,'converted'=>$converted,'rate'=>$count?round(100*$converted/$count,2):0,'won_count'=>(clone $won)->count(),'sales'=>$totals(clone $won),'pipeline'=>$totals(clone $open),'overdue'=>(clone $open)->where('next_follow_up_at','<',now())->count(),'upcoming'=>(clone $open)->whereBetween('next_follow_up_at',[now(),now()->addDays(7)])->count(),'statuses'=>$group(clone $q,'status'),'sources'=>$group(clone $q,'utm_source'),'campaigns'=>$group(clone $q,'utm_campaign'),'products'=>$group(clone $q,'product_id')->map(function($row)use($names){$row->label=$names[$row->label] ?? 'Unknown';return $row;}),'trend'=>(clone $won)->whereNotNull('deal_value')->selectRaw("DATE_FORMAT(converted_at, '%Y-%m') as month, deal_currency, SUM(deal_value) as total")->groupBy('month','deal_currency')->orderBy('month')->get(),'target'=>\App\Models\WebsiteConfig::find(1)?->monthly_sales_target_idr];
 }
}
