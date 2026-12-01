<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('website_configs', function(Blueprint $table){
  foreach(['gtm','clarity','meta_pixel','linkedin_insight'] as $provider){$table->boolean($provider.'_enabled')->default(false);$table->string($provider.'_id',64)->nullable();}
 }); }
 public function down(): void { Schema::table('website_configs', function(Blueprint $table){foreach(['gtm','clarity','meta_pixel','linkedin_insight'] as $provider){$table->dropColumn([$provider.'_enabled',$provider.'_id']);}}); }
};
