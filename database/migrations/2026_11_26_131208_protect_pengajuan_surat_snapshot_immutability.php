<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | PERLINDUNGAN SNAPSHOT HISTORIS CHR
    |--------------------------------------------------------------------------
    |
    | Snapshot bersifat append-only.
    |
    | INSERT : diizinkan.
    | SELECT : diizinkan.
    | UPDATE : dilarang.
    | DELETE : dilarang.
    |
    */

    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | PENGAMAN UPDATE
        |--------------------------------------------------------------------------
        */

        DB::unprepared("
            CREATE TRIGGER IF NOT EXISTS
                trg_chr_snapshot_before_update

            BEFORE UPDATE
            ON pengajuan_surat_snapshot

            FOR EACH ROW

            BEGIN
                SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT =
                    'Snapshot historis CHR tidak boleh diubah.';
            END
        ");

        /*
        |--------------------------------------------------------------------------
        | PENGAMAN DELETE
        |--------------------------------------------------------------------------
        */

        DB::unprepared("
            CREATE TRIGGER IF NOT EXISTS
                trg_chr_snapshot_before_delete

            BEFORE DELETE
            ON pengajuan_surat_snapshot

            FOR EACH ROW

            BEGIN
                SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT =
                    'Snapshot historis CHR tidak boleh dihapus.';
            END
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
            'Rollback proteksi snapshot CHR dinonaktifkan '
            . 'untuk melindungi integritas data historis.'
        );
    }
};
