<?php
namespace App\Jobs;
use Illuminate\Contracts\Queue\{ShouldQueue,ShouldBeUnique};
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
class HealthHeartbeat implements ShouldQueue,ShouldBeUnique {
 use Queueable;
 public int $uniqueFor=600;
 public int $tries=1;
 public function handle(): void {Cache::put('selyno:heartbeat:queue',time(),1800);}
}
