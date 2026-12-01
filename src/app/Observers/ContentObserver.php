<?php
namespace App\Observers;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
class ContentObserver {
 public function created(Model $model): void {$this->record($model,'created');}
 public function updated(Model $model): void {$this->record($model,'updated');}
 public function deleted(Model $model): void {$this->record($model,'deleted');}
 private function record(Model $model,string $event): void {
  ActivityLog::create(['user_id'=>auth()->id(),'subject_type'=>$model::class,'subject_id'=>$model->getKey(),'event'=>$event,'changed_fields'=>$event==='updated'?array_values(array_diff(array_keys($model->getChanges()),['updated_at'])):null]);
 }
}
