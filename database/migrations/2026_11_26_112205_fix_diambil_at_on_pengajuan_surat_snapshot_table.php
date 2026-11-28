<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | PERBAIKAN TIMESTAMP SNAPSHOT HISTORIS CHR
    |--------------------------------------------------------------------------
    |
    | Kolom diambil_at merupakan waktu pengambilan snapshot.
    |
    | Nilai tersebut tidak boleh berubah secara otomatis
    | ketika terjadi perubahan pada baris snapshot.
    |
    | Migration ini menghapus atribut:
    | ON UPDATE CURRENT_TIMESTAMP
    |
    | Tidak menghapus tabel, data, index,
    | maupun foreign key yang sudah tersedia.
    |
    */

    public function up(): void
    {
        DB::statement("
            ALTER TABLE `pengajuan_surat_snapshot`
            MODIFY COLUMN `diambil_at`
            TIMESTAMP NOT NULL
            DEFAULT CURRENT_TIMESTAMP
        ");
    }

    /*
    |--------------------------------------------------------------------------
    | PENGAMAN ROLLBACK
    |--------------------------------------------------------------------------
    */

    public function down(): void
    {
        throw new \RuntimeException(
            'Rollback perbaikan timestamp snapshot '
            . 'dinonaktifkan untuk melindungi '
            . 'integritas riwayat historis CHR.'
        );
    }
};
