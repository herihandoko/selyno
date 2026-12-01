<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('products', function (Blueprint $table) {
   $table->string('availability')->default('concept')->index();
   foreach (['banner','icon','og_image'] as $field) $table->string($field)->nullable();
   $table->string('cta_en',80)->nullable();
   $table->string('cta_id',80)->nullable();
   $table->index(['status','featured','sort_order'], 'products_catalog_index');
  });
 }
 public function down(): void {
  Schema::table('products', function (Blueprint $table) {
   $table->dropIndex('products_catalog_index');
   $table->dropIndex(['availability']);
   $table->dropColumn(['availability','banner','icon','og_image','cta_en','cta_id']);
  });
 }
};
