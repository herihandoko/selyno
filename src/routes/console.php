<?php
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
Artisan::command('selyno:admin', function () {
 $email=$this->ask('Admin email'); $password=$this->secret('Password (minimum 12 characters)');
 if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen((string)$password)<12 || User::where('email',$email)->exists()) { $this->error('Invalid email/password or existing user'); return 1; }
 $user=new User(['name'=>'Administrator','email'=>$email,'password'=>$password]); $user->is_admin=true; $user->save(); $user->assignRole("super-admin"); $this->info('Administrator created'); return 0;
});

Artisan::command('selyno:doctor', function () {
    $checks = [
        'MySQL connection' => fn () => \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'mysql' && (bool) \Illuminate\Support\Facades\DB::select('SELECT 1'),
        'Redis connection' => function () { \Illuminate\Support\Facades\Redis::connection()->ping(); return true; },
        'Catalog seed' => function () {
            $slugs = array_keys(json_decode(file_get_contents(resource_path('data/selyno-products.json')), true, 512, JSON_THROW_ON_ERROR));
            return count($slugs) === 12 && \App\Models\Product::whereIn('slug', $slugs)->count() === 12;
        },
        'Administrator exists' => fn () => User::role('super-admin')->where('is_admin', true)->exists(),
        'Application key' => fn () => !empty(config('app.key')),
        'Storage writable' => fn () => is_writable(storage_path('logs')) && is_writable(base_path('bootstrap/cache')),
        'Redis queue configured' => fn () => config('queue.default') === 'redis',
    ];
    $failed = 0;
    foreach ($checks as $name => $check) {
        try { $ok = $check(); } catch (\Throwable $e) { $ok = false; }
        $this->line(($ok ? 'PASS ' : 'FAIL ').$name);
        if (!$ok) $failed++;
    }
    return $failed ? 1 : 0;
});

Artisan::command('selyno:staff {role : editor or sales}', function () {
 $role=$this->argument('role');
 if (!in_array($role,['editor','sales'],true)) return 1;
 $email=$this->ask('Staff email'); $name=$this->ask('Name'); $password=$this->secret('Password (minimum 12 characters)');
 if (!filter_var($email,FILTER_VALIDATE_EMAIL) || !is_string($name) || trim($name)==='' || strlen((string)$password)<12 || User::where('email',$email)->exists()) return 1;
 \Illuminate\Support\Facades\DB::transaction(function() use ($email,$name,$password,$role) {
  $user=new User(compact('email','name','password')); $user->is_admin=true; $user->save(); $user->assignRole($role);
 });
 $this->info('Staff created'); return 0;
});

Artisan::command('selyno:retry-lead-notifications', function () {
 \App\Models\Lead::whereNull('notified_at')->chunkById(100,function($leads){foreach($leads as $lead) \App\Jobs\NotifyLead::dispatch($lead->id);});
 $this->info('Pending notifications queued.');
});

Artisan::command('selyno:email-sweep', function () {
 if (!config('selyno.email_automation')) return;
 $service=app(\App\Services\EmailAutomation::class);
 \App\Models\Lead::whereIn('status',['new','contacted','negotiation'])->whereNotNull('next_follow_up_at')->where('next_follow_up_at','<=',now())->chunkById(100,function($leads)use($service){foreach($leads as $lead)$service->enqueue($lead,'followup');});
 \App\Models\EmailDelivery::where('status','pending')->chunkById(100,function($rows){foreach($rows as $row) \App\Jobs\SendAutomationEmail::dispatch($row->id);});
});
\Illuminate\Support\Facades\Schedule::command('selyno:email-sweep')->everyFiveMinutes()->withoutOverlapping();
Artisan::command('selyno:retry-email {id}',function(){ $d=\App\Models\EmailDelivery::findOrFail($this->argument('id')); if($d->status!=='failed')return 1; $d->update(['status'=>'pending']); \App\Jobs\SendAutomationEmail::dispatch($d->id); });

Artisan::command('selyno:indexnow',function(){ $this->info('Accepted URLs: '.app(\App\Services\IndexNow::class)->flush()); });
\Illuminate\Support\Facades\Schedule::command('selyno:indexnow')->everyFifteenMinutes()->withoutOverlapping();
Artisan::command('selyno:seo-check',function(){ $s=app(\App\Services\IndexNow::class); $c=\App\Models\WebsiteConfig::find(1); foreach(['Indexing enabled'=>config('selyno.indexable'),'HTTPS origin'=>str_starts_with($s->origin(),'https://'),'Bing token configured'=>filled($c?->bing_verification_token),'IndexNow ready'=>$s->ready(),'Privacy policy published'=>\App\Models\Page::published()->where('slug','privacy-policy')->exists()] as $name=>$ok) $this->line(($ok?'OK ':'CHECK ').$name); });

Artisan::command('selyno:health',function(){ $health=app(\App\Services\SystemHealth::class)->snapshot(); $this->line(json_encode($health,JSON_PRETTY_PRINT)); return collect($health['checks'])->every(fn($c)=>$c['ok'])?0:1; });
Artisan::command('selyno:heartbeat',function(){ \Illuminate\Support\Facades\Cache::put('selyno:heartbeat:scheduler',time(),1800); \App\Jobs\HealthHeartbeat::dispatch()->onConnection('redis'); });
\Illuminate\Support\Facades\Schedule::command('selyno:heartbeat')->everyFiveMinutes()->withoutOverlapping();
