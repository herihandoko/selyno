<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('leads',fn(Blueprint $t)=>$t->string('locale',2)->default('en')); Schema::create('email_deliveries',function(Blueprint $t){$t->id();$t->foreignId('lead_id')->constrained()->cascadeOnDelete();$t->string('kind',32);$t->string('dedupe_key',64)->unique();$t->string('status',20)->default('pending')->index();$t->unsignedInteger('attempts')->default(0);$t->timestamp('sent_at')->nullable();$t->timestamp('scheduled_for')->nullable();$t->timestamps();}); }
 public function down(): void {Schema::dropIfExists('email_deliveries');Schema::table('leads',fn(Blueprint $t)=>$t->dropColumn('locale'));}
};
