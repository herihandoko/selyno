<x-filament-panels::page>
 <style>
 .selyno-bi{display:grid;gap:24px;min-width:0;--bi-panel:#fff;--bi-border:#e2e8f0;--bi-muted:#64748b;--bi-accent:#6559d9}
 .dark .selyno-bi{--bi-panel:#151d2d;--bi-border:#29354b;--bi-muted:#a5b2c8;--bi-accent:#9b91ff}
 .selyno-bi .bi-filter,.selyno-bi .bi-kpi{background:var(--bi-panel);border:1px solid var(--bi-border);border-radius:16px;padding:20px}
 .selyno-bi .bi-filter{display:flex;flex-wrap:wrap;align-items:end;gap:16px}
 .selyno-bi .bi-filter label{display:grid;gap:8px;font-size:13px;font-weight:600;flex:1 1 150px}
 .selyno-bi input[type=date]{width:100%;min-height:42px;border:1px solid var(--bi-border);border-radius:9px;padding:8px 12px;background:var(--bi-panel);color:inherit;color-scheme:light}
 .dark .selyno-bi input[type=date]{color-scheme:dark}
 .selyno-bi .bi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
 .selyno-bi .bi-pair{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
 .selyno-bi .bi-kpi{display:grid;gap:12px;min-width:0}
 .selyno-bi .bi-icon{display:grid;place-items:center;width:38px;height:38px;border-radius:10px;background:rgba(120,105,235,.14);color:var(--bi-accent);font-size:20px}
 .selyno-bi .bi-label,.selyno-bi .bi-note{color:var(--bi-muted);font-size:13px;line-height:1.6}
 .selyno-bi .bi-value{font-size:32px;font-weight:700;line-height:1.2;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}
 .selyno-bi .bi-scroll{overflow-x:auto;min-width:0}
 .selyno-bi table{width:100%;border-collapse:collapse;font-size:13px;text-align:left}
 .selyno-bi th,.selyno-bi td{padding:12px 8px;border-bottom:1px solid var(--bi-border);overflow-wrap:anywhere}
 .selyno-bi th{color:var(--bi-muted);font-weight:600}
 .selyno-bi td:not(:first-child),.selyno-bi th:not(:first-child){text-align:right;font-variant-numeric:tabular-nums}
 .selyno-bi progress{width:100%;height:12px;accent-color:var(--bi-accent)}
 .selyno-bi .bi-trend-row{display:grid;gap:6px;margin:12px 0;font-size:13px}
 .selyno-bi .bi-track{height:8px;border-radius:99px;background:var(--bi-border);overflow:hidden}
 .selyno-bi .bi-fill{height:100%;background:var(--bi-accent);border-radius:99px}
 @media(max-width:1100px){.selyno-bi .bi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
 @media(max-width:700px){.selyno-bi .bi-grid,.selyno-bi .bi-pair{grid-template-columns:minmax(0,1fr)}.selyno-bi .bi-filter{align-items:stretch}}
 </style>
 <div class="selyno-bi">
 <p class="bi-note">Monitor sales performance, lead acquisition and follow-up activity.</p>
 <form wire:submit="apply" class="bi-filter">
  <label><span>From</span><input type="date" wire:model="from" class="rounded-lg border-gray-500 dark:bg-gray-900" required></label>
  <label><span>To</span><input type="date" wire:model="to" class="rounded-lg border-gray-500 dark:bg-gray-900" required></label>
  <x-filament::button type="submit">Apply</x-filament::button>
  <x-filament::button type="button" wire:click="export">Export converted deals CSV</x-filament::button>
 </form>
 <p class="bi-note">Lead cohort uses inquiry date; agreed sales use conversion date. Open pipeline and follow-ups are current snapshots. Dates use application timezone.</p>
 <div class="bi-grid">
 @foreach(['New inquiries in period'=>$report['count'],'Cohort currently converted'=>$report['converted'],'Cohort conversion rate'=>$report['rate'].'%','Deals converted in period'=>$report['won_count'],'Overdue follow-ups'=>$report['overdue'],'Follow-ups next 7 days'=>$report['upcoming']] as $label=>$value)
 <div class="bi-kpi"><span class="bi-icon" aria-hidden="true">{{ ['↗','✓','%','◇','!','◷'][$loop->index] }}</span><p class="bi-label">{{ $label }}</p><p class="bi-value">{{ $value }}</p></div>
 @endforeach
 </div>
 <div class="bi-pair">
 @foreach(['sales'=>'Agreed sales in period','pipeline'=>'Current open pipeline'] as $key=>$label)
 <x-filament::section :heading="$label">
 @forelse($report[$key] as $row)<p class="bi-value">{{ $row->deal_currency }} {{ number_format((float)$row->total, 2) }}</p><p class="bi-note">{{ $row->deals }} valued deals</p>@empty<p>No valued deals.</p>@endforelse
 </x-filament::section>
 @endforeach
 </div>
 <x-filament::section heading="Monthly IDR target">
 @php($monthStart = now()->startOfMonth()->toDateString())
 @php($monthSales = app(\App\Services\BusinessReport::class)->converted($monthStart,now()->endOfMonth()->toDateString())->where('deal_currency','IDR')->sum('deal_value'))
 <p>Current month agreed sales: IDR {{ $monthSales }}</p>
 <p>Target: {{ $report['target'] ?? 'Not configured' }}</p>
 @if($report['target'] > 0)<progress max="100" value="{{ min(100,100*$monthSales/$report['target']) }}"></progress><p>{{ round(100*$monthSales/$report['target'],1) }}%</p>@endif
 </x-filament::section>
 <div class="bi-pair">
 @foreach(['statuses'=>'Current status of inquiry cohort','products'=>'Product performance','sources'=>'Acquisition source','campaigns'=>'Campaign performance'] as $key=>$label)
 <x-filament::section :heading="$label"><div class="bi-scroll"><table class="w-full text-sm"><thead><tr><th class="text-left">Name</th><th>Inquiries</th><th>Currently converted</th></tr></thead><tbody>@forelse($report[$key] as $row)<tr><td>{{ $row->label ?? 'Unknown' }}</td><td class="text-center">{{ $row->total }}</td><td class="text-center">{{ $row->converted }}</td></tr>@empty<tr><td colspan="3">No data.</td></tr>@endforelse</tbody></table></div></x-filament::section>
 @endforeach
 </div>
 <x-filament::section heading="Monthly agreed sales trend">
 @forelse($report['trend']->groupBy('deal_currency') as $currency=>$rows)
 <h3>{{ $currency }}</h3>
 @php($peak = max(0.01, (float)$rows->max('total')))
 @foreach($rows as $point)
 <div class="bi-trend-row"><span>{{ $point->month }} · {{ number_format((float)$point->total, 2) }}</span><div class="bi-track"><div class="bi-fill" style="width: {{ max(0,min(100,100*(float)$point->total/$peak)) }}%"></div></div></div>
 @endforeach
 @empty<p class="bi-note">No converted sales in this period.</p>@endforelse
 <div class="bi-scroll"><table class="w-full text-sm"><thead><tr><th>Month</th><th>Currency</th><th>Value</th></tr></thead><tbody>@foreach($report['trend'] as $row)<tr><td>{{ $row->month }}</td><td>{{ $row->deal_currency }}</td><td>{{ $row->total }}</td></tr>@endforeach</tbody></table></div></x-filament::section>
 </div>
</x-filament-panels::page>
