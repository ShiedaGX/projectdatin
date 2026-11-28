<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI STRUKTUR SEBELUM MIGRASI
        |--------------------------------------------------------------------------
        */

        foreach ([
            'rute_subsidi_moda',
            'pengajuan_surat',
        ] as $tabel) {
            if (!Schema::hasTable($tabel)) {
                throw new \RuntimeException(
                    "Tabel {$tabel} tidak ditemukan."
                );
            }

            if (Schema::hasColumn($tabel, 'siklus_review')) {
                throw new \RuntimeException(
                    "Kolom siklus_review sudah tersedia pada {$tabel}."
                );
            }
        }

        if (
            !Schema::hasColumn(
                'pengajuan_surat',
                'id_rute_subsidi_moda'
            )
        ) {
            throw new \RuntimeException(
                'Relasi multimoda pada pengajuan_surat belum tersedia.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KONSISTENSI CHR LAMA
        |--------------------------------------------------------------------------
        */

        $relasiTidakSesuai = DB::table('pengajuan_surat as ps')
            ->leftJoin(
                'rute_subsidi_moda as rm',
                'rm.id_rute_subsidi_moda',
                '=',
                'ps.id_rute_subsidi_moda'
            )
            ->where(function ($q) {
                $q->whereNull('rm.id_rute_subsidi_moda')
                    ->orWhereNull('ps.id_rute_subsidi')
                    ->orWhereNull('ps.id_moda')
                    ->orWhereColumn(
                        'ps.id_rute_subsidi',
                        '!=',
                        'rm.id_rute_subsidi'
                    )
                    ->orWhereColumn(
                        'ps.id_moda',
                        '!=',
                        'rm.id_moda'
                    );
            })
            ->exists();

        if ($relasiTidakSesuai) {
            throw new \RuntimeException(
                'Migrasi dibatalkan karena terdapat relasi CHR yang tidak sesuai.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI CHR AKTIF GANDA
        |--------------------------------------------------------------------------
        */

        $duplikat = DB::table('pengajuan_surat')
            ->whereNotNull('id_rute_subsidi_moda')
            ->whereIn('status', [
                'Draf',
                'Terkirim',
                'Dalam Review',
                'Disetujui',
            ])
            ->selectRaw(
                'id_rute_subsidi_moda, COUNT(*) as jumlah'
            )
            ->groupBy('id_rute_subsidi_moda')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        if ($duplikat->isNotEmpty()) {
            throw new \RuntimeException(
                'Migrasi dibatalkan karena terdapat CHR aktif ganda.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SIKLUS REVIEW PADA RELASI MODA
        |--------------------------------------------------------------------------
        |
        | Setiap moda memulai siklus review dari angka 1.
        |
        | Siklus akan bertambah jika cakupan moda mengalami
        | perubahan material dan harus ditinjau kembali.
        |
        */

        Schema::table(
            'rute_subsidi_moda',
            function (Blueprint $table) {
                $table->unsignedInteger('siklus_review')
                    ->default(1)
                    ->after('status_pengajuan');
            }
        );

        /*
        |--------------------------------------------------------------------------
        | SIKLUS REVIEW PADA PENGAJUAN CHR
        |--------------------------------------------------------------------------
        |
        | CHR lama tetap disimpan sebagai bagian dari
        | siklus awal.
        |
        | Pengajuan CHR berikutnya akan mengikuti siklus
        | review pada relasi moda ketika dibuat.
        |
        */

        Schema::table(
            'pengajuan_surat',
            function (Blueprint $table) {
                $table->unsignedInteger('siklus_review')
                    ->default(1)
                    ->after('id_rute_subsidi_moda');

                /*
                | Index untuk pencarian CHR berdasarkan:
                | - Relasi moda
                | - Siklus review
                | - Status CHR
                */

                $table->index(
                    [
                        'id_rute_subsidi_moda',
                        'siklus_review',
                        'status',
                    ],
                    'idx_ps_moda_siklus_status'
                );
            }
        );
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | PERLINDUNGAN RIWAYAT MULTIMODA
        |--------------------------------------------------------------------------
        |
        | Rollback otomatis tidak diizinkan karena dapat
        | menghilangkan informasi siklus review historis.
        |
        */

        throw new \RuntimeException(
            'Rollback otomatis tidak diizinkan. '
            . 'Gunakan backup database sebelum migrasi '
            . 'jika diperlukan pemulihan.'
        );
    }
};
