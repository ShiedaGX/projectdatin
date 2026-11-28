<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Mendukung laporan induk multimoda.
     *
     * Data lama tetap mempertahankan id_moda.
     * Laporan dengan struktur baru menggunakan
     * tabel rute_subsidi_moda sebagai sumber moda.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE `rute_subsidi`
            MODIFY COLUMN `id_moda`
            BIGINT UNSIGNED NULL DEFAULT NULL
        ");
    }

    /**
     * Rollback otomatis dinonaktifkan untuk
     * mencegah kerusakan laporan multimoda.
     */
    public function down(): void
    {
        throw new \RuntimeException(
            'Rollback otomatis dinonaktifkan. '
            . 'Gunakan backup database apabila diperlukan.'
        );
    }
};
