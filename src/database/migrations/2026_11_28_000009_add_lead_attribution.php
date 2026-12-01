<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {Schema::table('leads',function(Blueprint $table){foreach(['utm_source','utm_medium','utm_campaign'] as $field) $table->string($field,100)->nullable()->index(); $table->json('first_touch')->nullable();$table->json('last_touch')->nullable();});}
 public function down(): void {Schema::table('leads',function(Blueprint $table){foreach(['utm_source','utm_medium','utm_campaign'] as $field)$table->dropIndex([$field]);$table->dropColumn(['utm_source','utm_medium','utm_campaign','first_touch','last_touch']);});}
};
