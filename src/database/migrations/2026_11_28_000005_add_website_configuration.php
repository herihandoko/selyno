<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('website_configs', function(Blueprint $table){
   $table->id();
            $table->string('hero_title_en')->nullable();
            $table->string('hero_title_id')->nullable();
            $table->string('hero_accent_en')->nullable();
            $table->string('hero_accent_id')->nullable();
            $table->text('hero_subtitle_en')->nullable();
            $table->text('hero_subtitle_id')->nullable();
            $table->string('primary_cta_en')->nullable();
            $table->string('primary_cta_id')->nullable();
            $table->string('secondary_cta_en')->nullable();
            $table->string('secondary_cta_id')->nullable();
            $table->string('hero_alt_en')->nullable();
            $table->string('hero_alt_id')->nullable();
            $table->string('seo_title_en')->nullable();
            $table->string('seo_title_id')->nullable();
            $table->text('seo_description_en')->nullable();
            $table->text('seo_description_id')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('og_image')->nullable();
            $table->string('company_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_whatsapp')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('ga_measurement_id')->nullable();
            $table->string('search_console_token')->nullable();
            $table->string('notification_email')->nullable();
            $table->boolean('analytics_enabled')->default(false);
   $table->timestamps();
  });
  Schema::create('navigation_items', function(Blueprint $table){
   $table->id(); $table->string('location'); $table->string('label_en'); $table->string('label_id'); $table->string('url'); $table->unsignedInteger('sort_order')->default(0); $table->boolean('enabled')->default(true); $table->timestamps(); $table->index(['location','enabled','sort_order']);
  });
  Schema::create('seo_redirects', function(Blueprint $table){
   $table->id(); $table->string('source_path')->unique(); $table->string('target_path'); $table->unsignedSmallInteger('status_code')->default(301); $table->boolean('enabled')->default(true); $table->timestamps();
  });
  \Illuminate\Support\Facades\DB::table('website_configs')->insert(['id'=>1,'company_name'=>'SELYNO Labs','hero_title_en'=>'Make Work','hero_accent_en'=>'Flow.','hero_subtitle_en'=>'Software products that simplify workflows and automate repetitive tasks.','primary_cta_en'=>'Explore Products','secondary_cta_en'=>'Try Demo','hero_title_id'=>'Buat Pekerjaan','hero_accent_id'=>'Mengalir.','hero_subtitle_id'=>'Produk software yang menyederhanakan alur kerja dan mengotomatiskan tugas berulang.','primary_cta_id'=>'Jelajahi Produk','secondary_cta_id'=>'Coba Demo','created_at'=>now(),'updated_at'=>now()]);
 }
 public function down(): void {Schema::dropIfExists('seo_redirects'); Schema::dropIfExists('navigation_items'); Schema::dropIfExists('website_configs');}
};
