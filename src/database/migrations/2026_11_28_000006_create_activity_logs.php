<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('activity_logs',function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('subject_type');$t->unsignedBigInteger('subject_id');$t->string('event',20);$t->json('changed_fields')->nullable();$t->timestamps();$t->index(['subject_type','subject_id']);}); }
 public function down(): void { Schema::dropIfExists('activity_logs'); }
};
