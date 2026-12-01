<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('media_assets', function(Blueprint $t){ $t->id(); $t->string('name'); $t->string('path')->unique(); $t->string('alt_en')->nullable(); $t->string('alt_id')->nullable(); $t->timestamps(); });
  Schema::create('product_screenshots', function(Blueprint $t){ $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->foreignId('media_asset_id')->constrained()->restrictOnDelete(); $t->string('caption_en')->nullable(); $t->string('caption_id')->nullable(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps(); });
  Schema::table('products', function(Blueprint $t){ $t->json('features')->nullable(); $t->json('benefits')->nullable(); $t->json('faqs')->nullable(); $t->string('video_url')->nullable(); });
 }
 public function down(): void { Schema::table('products', fn(Blueprint $t)=>$t->dropColumn(['features','benefits','faqs','video_url'])); Schema::dropIfExists('product_screenshots'); Schema::dropIfExists('media_assets'); }
};
