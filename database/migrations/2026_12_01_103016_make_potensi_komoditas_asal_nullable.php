<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE rute_subsidi_potensi_komoditas
            MODIFY jumlah DECIMAL(16,2) UNSIGNED NULL,
            MODIFY id_satuan_data BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        if (DB::table('rute_subsidi_potensi_komoditas')
            ->whereNull('jumlah')
            ->orWhereNull('id_satuan_data')
            ->exists()) {
            throw new \RuntimeException('Masih terdapat data potensi tanpa jumlah atau satuan.');
        }

        DB::statement('ALTER TABLE rute_subsidi_potensi_komoditas
            MODIFY jumlah DECIMAL(16,2) UNSIGNED NOT NULL,
            MODIFY id_satuan_data BIGINT UNSIGNED NOT NULL');
    }
};