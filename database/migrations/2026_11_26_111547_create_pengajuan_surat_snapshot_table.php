<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | SNAPSHOT HISTORIS PENGAJUAN SURAT CHR
    |--------------------------------------------------------------------------
    |
    | Satu pengajuan surat CHR memiliki maksimal satu snapshot.
    |
    | Snapshot dibuat ketika CHR dikirim kepada INTRAM.
    | Snapshot tidak dibuat ketika CHR masih berstatus draf.
    |
    | Data historis dipertahankan meskipun cakupan tujuan,
    | komoditas, atau siklus review laporan berubah.
    |
    */

    public function up(): void
    {
        Schema::create(
            'pengajuan_surat_snapshot',
            function (Blueprint $table) {

                /*
                |--------------------------------------------------------------------------
                | PRIMARY KEY
                |--------------------------------------------------------------------------
                */

                $table->bigIncrements(
                    'id_snapshot'
                );

                /*
                |--------------------------------------------------------------------------
                | RELASI PENGAJUAN SURAT
                |--------------------------------------------------------------------------
                */

                $table->unsignedBigInteger(
                    'id_pengajuan_surat'
                );

                $table->unique(
                    'id_pengajuan_surat',
                    'uq_chr_snapshot_pengajuan'
                );

                /*
                |--------------------------------------------------------------------------
                | INFORMASI VERSI DAN SIKLUS
                |--------------------------------------------------------------------------
                */

                $table->unsignedInteger(
                    'versi_snapshot'
                )->default(1);

                $table->unsignedInteger(
                    'siklus_review'
                );

                /*
                |--------------------------------------------------------------------------
                | DATA HISTORIS
                |--------------------------------------------------------------------------
                */

                $table->json(
                    'data_snapshot'
                );

                /*
                |--------------------------------------------------------------------------
                | INTEGRITAS SNAPSHOT
                |--------------------------------------------------------------------------
                */

                $table->char(
                    'hash_snapshot',
                    64
                );

                /*
                |--------------------------------------------------------------------------
                | WAKTU PENGAMBILAN SNAPSHOT
                |--------------------------------------------------------------------------
                */

                $table->timestamp(
                    'diambil_at'
                );

                $table->timestamp(
                    'created_at'
                )->useCurrent();

                /*
                |--------------------------------------------------------------------------
                | FOREIGN KEY
                |--------------------------------------------------------------------------
                |
                | CHR yang telah memiliki snapshot tidak
                | boleh dihapus secara langsung.
                |
                */

                $table->foreign(
                    'id_pengajuan_surat',
                    'fk_chr_snapshot_pengajuan'
                )
                    ->references(
                        'id_pengajuan_surat'
                    )
                    ->on(
                        'pengajuan_surat'
                    )
                    ->restrictOnDelete()
                    ->restrictOnUpdate();

                /*
                |--------------------------------------------------------------------------
                | INDEX RIWAYAT
                |--------------------------------------------------------------------------
                */

                $table->index(
                    'diambil_at',
                    'idx_chr_snapshot_diambil'
                );

                /*
                |--------------------------------------------------------------------------
                | STORAGE ENGINE
                |--------------------------------------------------------------------------
                */

                $table->engine = 'InnoDB';
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PENGAMAN ROLLBACK
    |--------------------------------------------------------------------------
    |
    | Snapshot merupakan data historis.
    | Penghapusan tabel tidak boleh dilakukan melalui
    | rollback migration biasa.
    |
    */

    public function down(): void
    {
        throw new \RuntimeException(
            'Rollback tabel pengajuan_surat_snapshot '
            . 'dinonaktifkan untuk melindungi '
            . 'riwayat historis CHR.'
        );
    }
};
