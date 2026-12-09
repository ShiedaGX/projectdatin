<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Install new protection before removing the old, unconditional trigger.
        DB::unprepared("
            CREATE TRIGGER trg_chr_snapshot_guard_admin_delete
            BEFORE DELETE ON pengajuan_surat_snapshot FOR EACH ROW
            BEGIN
                IF NOT (@ias_admin_delete_chr_id <=> OLD.id_pengajuan_surat) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Snapshot historis CHR tidak boleh dihapus.';
                END IF;
            END
        ");
        DB::unprepared('DROP TRIGGER IF EXISTS trg_chr_snapshot_before_delete');
    }

    public function down(): void
    {
        DB::unprepared("
            CREATE TRIGGER trg_chr_snapshot_before_delete
            BEFORE DELETE ON pengajuan_surat_snapshot FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Snapshot historis CHR tidak boleh dihapus.';
            END
        ");
        DB::unprepared('DROP TRIGGER IF EXISTS trg_chr_snapshot_guard_admin_delete');
    }
};
