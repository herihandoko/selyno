<?php
namespace App\Filament\Widgets;
use App\Models\{Product,Article,Lead};
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
class CmsStats extends StatsOverviewWidget {
 protected function getStats(): array {
  $user=auth()->user(); $stats=[];
  if ($user?->can('products.view')) {$stats[]=Stat::make('Products',Product::count());$stats[]=Stat::make('Published products',Product::published()->count());}
  if ($user?->can('articles.view')) $stats[]=Stat::make('Published articles',Article::published()->count());
  if ($user?->can('leads.view')) {$stats[]=Stat::make('New leads',Lead::where('status','new')->count());$stats[]=Stat::make('Converted leads',Lead::where('status','converted')->count());}
  return $stats;
 }
}
