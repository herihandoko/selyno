<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('blog_categories', function(Blueprint $t){$t->id();$t->string('slug')->unique();$t->string('name_en');$t->string('name_id');$t->timestamps();});
  Schema::create('blog_tags', function(Blueprint $t){$t->id();$t->string('slug')->unique();$t->string('name_en');$t->string('name_id');$t->timestamps();});
  Schema::table('articles', function(Blueprint $t){$t->foreignId('blog_category_id')->nullable()->constrained()->nullOnDelete();$t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();$t->text('excerpt_en')->nullable();$t->text('excerpt_id')->nullable();});
  Schema::create('article_blog_tag', function(Blueprint $t){$t->foreignId('article_id')->constrained()->cascadeOnDelete();$t->foreignId('blog_tag_id')->constrained()->cascadeOnDelete();$t->primary(['article_id','blog_tag_id']);});
  foreach(['articles','pages'] as $table) Schema::table($table,function(Blueprint $t){$t->timestamp('published_at')->nullable();$t->string('featured_image')->nullable();$t->string('og_image')->nullable();$t->index(['status','published_at']);});
 }
 public function down(): void {
  Schema::dropIfExists('article_blog_tag');
  Schema::table('articles',function(Blueprint $t){$t->dropConstrainedForeignId('blog_category_id');$t->dropConstrainedForeignId('author_id');$t->dropColumn(['excerpt_en','excerpt_id']);});
  foreach(['articles','pages'] as $table) Schema::table($table,function(Blueprint $t){$t->dropIndex(['status','published_at']);$t->dropColumn(['published_at','featured_image','og_image']);});
  Schema::dropIfExists('blog_tags');Schema::dropIfExists('blog_categories');
 }
};
