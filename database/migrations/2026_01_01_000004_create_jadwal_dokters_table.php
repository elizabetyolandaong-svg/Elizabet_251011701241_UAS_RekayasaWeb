<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_dokters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dokter_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('poli_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('hari', 10);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedSmallInteger('kuota')->default(10);
            $table->boolean('aktif')->default(true);

            $table->timestamps();

            $table->index(['dokter_id', 'hari', 'aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_dokters');
    }
};