<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('poli_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('nama');
            $table->string('spesialisasi')->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->boolean('aktif')->default(true);

            $table->timestamps();

            $table->index(['poli_id', 'aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokters');
    }
};