<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('leads',function(Blueprint $t){$t->decimal('deal_value',16,2)->nullable();$t->string('deal_currency',3)->default('IDR');$t->timestamp('first_contacted_at')->nullable();$t->timestamp('converted_at')->nullable()->index();$t->timestamp('next_follow_up_at')->nullable()->index();$t->string('lost_reason',500)->nullable();});
  Schema::create('lead_follow_ups',function(Blueprint $t){$t->id();$t->foreignId('lead_id')->constrained()->restrictOnDelete();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('channel',20);$t->text('notes');$t->timestamps();});
 }
 public function down(): void {Schema::dropIfExists('lead_follow_ups');Schema::table('leads',function(Blueprint $t){$t->dropIndex(['converted_at']);$t->dropIndex(['next_follow_up_at']);$t->dropColumn(['deal_value','deal_currency','first_contacted_at','converted_at','next_follow_up_at','lost_reason']);});}
};
