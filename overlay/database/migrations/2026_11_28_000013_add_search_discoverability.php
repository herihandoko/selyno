<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('website_configs',function(Blueprint $t){$t->string('bing_verification_token')->nullable();$t->boolean('allow_ai_search')->default(true);$t->boolean('allow_ai_training')->default(false);});
  Schema::create('indexnow_submissions',function(Blueprint $t){$t->id();$t->string('path',255)->unique();$t->uuid('revision');$t->timestamps();});
 }
 public function down(): void {Schema::dropIfExists('indexnow_submissions');Schema::table('website_configs',fn(Blueprint $t)=>$t->dropColumn(['bing_verification_token','allow_ai_search','allow_ai_training']));}
};
