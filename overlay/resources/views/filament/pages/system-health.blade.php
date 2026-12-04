<x-filament-panels::page>
<style>
.selyno-health{--panel:#fff;--border:#e2e8f0;--muted:#64748b;--accent:#6559d9;--good:#047857;--bad:#b45309;display:grid;gap:24px;min-width:0}
.dark .selyno-health{--panel:#151d2d;--border:#29354b;--muted:#a5b2c8;--accent:#9b91ff;--good:#34d399;--bad:#fbbf24}
.selyno-health .sh-card{background:var(--panel);border:1px solid var(--border);border-radius:16px;padding:20px;display:grid;gap:12px;min-width:0}
.selyno-health .sh-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.selyno-health .sh-row{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.selyno-health .sh-muted{color:var(--muted);font-size:13px;line-height:1.6;overflow-wrap:anywhere}
.selyno-health .sh-title{font-size:18px;font-weight:700}
.selyno-health .sh-value{font-size:30px;font-weight:700;line-height:1.2;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}
.selyno-health .sh-icon{display:grid;place-items:center;width:40px;height:40px;border-radius:10px;background:rgba(120,105,235,.14);color:var(--accent)}
.selyno-health .sh-icon svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.selyno-health .sh-good{color:var(--good)}.selyno-health .sh-bad{color:var(--bad)}
.selyno-health .sh-status{font-size:13px;font-weight:600;display:flex;align-items:center;gap:7px}.selyno-health .sh-dot{width:8px;height:8px;border-radius:50%;background:currentColor;display:inline-block}
@media(max-width:1100px){.selyno-health .sh-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:700px){.selyno-health .sh-grid{grid-template-columns:minmax(0,1fr)}}
</style>
<div class="selyno-health" wire:poll.60s.visible>
@php
 $checks = $health['checks'];
 $metrics = $health['metrics'];
 $healthy = count($checks) > 0 && collect($checks)->every(fn ($check) => $check['ok'] === true);
 $labels = ['database'=>'Database','redis'=>'Redis','storage'=>'Storage','scheduler'=>'Scheduler','queue'=>'Queue worker'];
 $icons = ['database'=>'M4 6c0-2 3.6-4 8-4s8 2 8 4-3.6 4-8 4-8-2-8-4v12c0 2 3.6 4 8 4s8-2 8-4V6 M4 12c0 2 3.6 4 8 4s8-2 8-4','redis'=>'M3 7l9-4 9 4-9 4-9-4 M3 12l9 4 9-4 M3 17l9 4 9-4','storage'=>'M4 5h16l2 14H2L4 5 M2 15h20 M6 17h1','scheduler'=>'M4 5h16v16H4z M4 10h16 M8 3v4 M16 3v4 M8 14h4','queue'=>'M4 6h16 M4 12h16 M4 18h16'];
 $metricLabels = ['queue_size'=>'Queue size','failed_jobs'=>'Failed jobs','email_pending'=>'Pending emails','indexnow_pending'=>'Pending IndexNow submissions','disk_free_bytes'=>'Available disk space'];
@endphp
<div class="sh-row"><p class="sh-muted">Monitor application readiness and background services.</p><x-filament::button type="button" wire:click="$refresh" wire:loading.attr="disabled">Refresh</x-filament::button></div>
<section class="sh-card">
 <div class="sh-row"><div><p class="sh-muted">Service health overview</p><h2 class="sh-title {{ $healthy ? 'sh-good' : 'sh-bad' }}">{{ $healthy ? 'All monitored services operational' : 'Service attention required' }}</h2></div><span class="sh-status {{ $healthy ? 'sh-good' : 'sh-bad' }}"><span class="sh-dot"></span>{{ $healthy ? 'Healthy' : 'Degraded' }}</span></div>
 <p class="sh-muted">Last checked: {{ $health['checked_at'] }} · Auto-refresh every 60 seconds while this page is visible</p>
</section>
<h2 class="sh-title">Infrastructure services</h2>
<div class="sh-grid">
@foreach($checks as $name=>$check)
 <section class="sh-card" wire:key="health-check-{{ $name }}">
  <div class="sh-row"><span class="sh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icons[$name] ?? 'M3 12h5l3-8 4 16 3-8h3' }}"/></svg></span><span class="sh-status {{ $check['ok'] ? 'sh-good' : 'sh-bad' }}"><span class="sh-dot"></span>{{ $check['ok'] ? 'Operational' : 'Unavailable / stale' }}</span></div>
  <h3 class="sh-title">{{ $labels[$name] ?? ucfirst($name) }}</h3>
  @isset($check['ms'])<p class="sh-muted">Check duration</p><p class="sh-value">{{ $check['ms'] }} <small class="sh-muted">ms</small></p>@endisset
  @if(array_key_exists('age_seconds',$check))<p class="sh-muted">Heartbeat age</p><p class="sh-value">{{ $check['age_seconds'] === null ? 'Unknown' : number_format($check['age_seconds']) }} @if($check['age_seconds'] !== null)<small class="sh-muted">sec</small>@endif</p>@endif
 </section>
@endforeach
</div>
<h2 class="sh-title">Operational metrics</h2>
<div class="sh-grid">
@foreach($metrics as $name=>$value)
 <section class="sh-card" wire:key="health-metric-{{ $name }}">
 <p class="sh-muted">{{ $metricLabels[$name] ?? ucfirst(str_replace('_',' ',$name)) }}</p>
 <p class="sh-value {{ $name === 'failed_jobs' && is_numeric($value) && $value > 0 ? 'sh-bad' : '' }}">@if($value === null || $value === false)Unknown @elseif($name === 'disk_free_bytes'){{ number_format($value / 1073741824, 2) }} <small class="sh-muted">GiB</small>@else{{ number_format($value) }}@endif</p>
 </section>
@endforeach
</div>
<section class="sh-card"><h2 class="sh-title">Monitoring notes</h2><p class="sh-muted">Heartbeats older than 15 minutes are stale. Queue size may include reserved and delayed jobs. Disk space refers to the application storage filesystem. Readiness endpoint: <a href="{{ url('/health/ready') }}" target="_blank" rel="noopener noreferrer" style="color:var(--accent);text-decoration:underline">/health/ready</a>.</p></section>
</div>
</x-filament-panels::page>
