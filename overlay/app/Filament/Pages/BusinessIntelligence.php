<?php
namespace App\Filament\Pages;
use Filament\Pages\Page;
use App\Services\BusinessReport;
use App\Models\Lead;
use Illuminate\Support\Facades\Gate;
class BusinessIntelligence extends Page {
 protected static string | \UnitEnum | null $navigationGroup='Sales';
 protected string $view='filament.pages.business-intelligence';
 public string $from=''; public string $to=''; #[\Livewire\Attributes\Locked] public string $appliedFrom=''; #[\Livewire\Attributes\Locked] public string $appliedTo='';
 public function mount(): void {Gate::authorize('viewAny',Lead::class);$this->from=now()->startOfMonth()->toDateString();$this->to=now()->toDateString();$this->appliedFrom=$this->from;$this->appliedTo=$this->to;}
 public static function canAccess(): bool {return auth()->user()?->can('viewAny',Lead::class) ?? false;}
 public function apply(): void {Gate::authorize('viewAny',Lead::class);app(BusinessReport::class)->bounds($this->from,$this->to);$this->appliedFrom=$this->from;$this->appliedTo=$this->to;}
 protected function getViewData(): array {Gate::authorize('viewAny',Lead::class);return ['report'=>app(BusinessReport::class)->report($this->appliedFrom,$this->appliedTo)];}
 public function export() {Gate::authorize('viewAny',Lead::class);$query=app(BusinessReport::class)->converted($this->appliedFrom,$this->appliedTo)->with('product');return response()->streamDownload(function()use($query){$out=fopen('php://output','w');fputcsv($out,['Lead ID','Product','Source','Campaign','Converted at','Currency','Agreed value'],',','"','');foreach($query->lazyById(500) as $lead){$row=[$lead->id,$lead->product?->name,$lead->utm_source,$lead->utm_campaign,$lead->converted_at?->toIso8601String(),$lead->deal_currency,$lead->deal_value];fputcsv($out,array_map(fn($v)=>preg_match('/^[\s]*[=+@-]|^[\t\r\n]/u',(string)$v)?"'".$v:$v,$row),',','"','');}fclose($out);},'converted-deals.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'no-store']);}
}
