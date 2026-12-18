<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('dokters',function(Blueprint $t){$t->id();$t->foreignId('poli_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();$t->string('nama');$t->string('spesialisasi')->nullable();$t->string('no_telepon',20)->nullable();$t->boolean('aktif')->default(true);$t->timestamps();$t->index(['poli_id','aktif']);}); } public function down(): void {Schema::dropIfExists('dokters');} };
