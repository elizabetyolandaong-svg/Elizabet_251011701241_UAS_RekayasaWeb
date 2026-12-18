
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropUnique('reservasi_slot_tanggal_unique');
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->unique(
                ['jadwal_dokter_id', 'tanggal_kunjungan'],
                'reservasi_slot_tanggal_unique'
            );
        });
    }
};
