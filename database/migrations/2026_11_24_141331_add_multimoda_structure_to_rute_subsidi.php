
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
        | 1. Relasi laporan dengan moda
        |--------------------------------------------------------------------------
        */

        Schema::create('rute_subsidi_moda', function (Blueprint $table) {
            $table->bigIncrements('id_rute_subsidi_moda');

            $table->unsignedBigInteger('id_rute_subsidi');
            $table->unsignedBigInteger('id_moda');

            $table->string('status_pengajuan', 30)
                ->default('Menunggu Persetujuan');

            $table->timestamps();

            $table->unique(
                ['id_rute_subsidi', 'id_moda'],
                'uq_rsm_rute_moda'
            );

            $table->unique(
                ['id_rute_subsidi', 'id_rute_subsidi_moda'],
                'uq_rsm_rute_id'
            );

            $table->index(
                ['id_moda', 'status_pengajuan'],
                'idx_rsm_moda_status'
            );

            $table->foreign('id_rute_subsidi', 'fk_rsm_rute')
                ->references('id_rute_subsidi')
                ->on('rute_subsidi')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('id_moda', 'fk_rsm_moda')
                ->references('id_moda')
                ->on('moda')
                ->cascadeOnUpdate();
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Index relasi tujuan laporan
        |--------------------------------------------------------------------------
        */

        Schema::table('rute_subsidi_tujuan', function (Blueprint $table) {
            $table->unique(
                ['id_rute_subsidi', 'id_rute_subsidi_tujuan'],
                'uq_rst_rute_id'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Relasi tujuan dengan moda
        |--------------------------------------------------------------------------
        */

        Schema::create('rute_subsidi_tujuan_moda', function (Blueprint $table) {
            $table->bigIncrements('id_rute_subsidi_tujuan_moda');

            $table->unsignedBigInteger('id_rute_subsidi');
            $table->unsignedBigInteger('id_rute_subsidi_tujuan');
            $table->unsignedBigInteger('id_rute_subsidi_moda');

            $table->timestamps();

            $table->unique(
                [
                    'id_rute_subsidi_tujuan',
                    'id_rute_subsidi_moda',
                ],
                'uq_rstm_tujuan_moda'
            );

            $table->foreign(
                [
                    'id_rute_subsidi',
                    'id_rute_subsidi_tujuan',
                ],
                'fk_rstm_tujuan'
            )
                ->references([
                    'id_rute_subsidi',
                    'id_rute_subsidi_tujuan',
                ])
                ->on('rute_subsidi_tujuan')
                ->cascadeOnDelete();

            $table->foreign(
                [
                    'id_rute_subsidi',
                    'id_rute_subsidi_moda',
                ],
                'fk_rstm_rute_moda'
            )
                ->references([
                    'id_rute_subsidi',
                    'id_rute_subsidi_moda',
                ])
                ->on('rute_subsidi_moda')
                ->cascadeOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Penanda laporan multimoda
        |--------------------------------------------------------------------------
        */

        Schema::table('rute_subsidi', function (Blueprint $table) {
            $table->boolean('is_multimoda')
                ->default(false)
                ->after('id_moda');
        });

        /*
        |--------------------------------------------------------------------------
        | 5. Relasi CHR dengan moda laporan
        |--------------------------------------------------------------------------
        */

        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->unsignedBigInteger('id_rute_subsidi_moda')
                ->nullable()
                ->after('id_rute_subsidi');

            $table->foreign(
                'id_rute_subsidi_moda',
                'fk_ps_rute_moda'
            )
                ->references('id_rute_subsidi_moda')
                ->on('rute_subsidi_moda')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });

        /*
        |--------------------------------------------------------------------------
        | 6. Relasi SRT dengan laporan induk
        |--------------------------------------------------------------------------
        */

        Schema::table('rekomendasi_teknis', function (Blueprint $table) {
            $table->unsignedBigInteger('id_rute_subsidi')
                ->nullable()
                ->after('id_pengajuan_surat');

            $table->boolean('is_aktif')
                ->default(false)
                ->after('id_rute_subsidi');

            $table->foreign(
                'id_rute_subsidi',
                'fk_rt_rute_induk'
            )
                ->references('id_rute_subsidi')
                ->on('rute_subsidi')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->index(
                ['id_rute_subsidi', 'is_aktif'],
                'idx_rt_rute_aktif'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | 7. Relasi verifikasi dengan moda laporan
        |--------------------------------------------------------------------------
        */

        Schema::table('verifikasi_pengajuan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_rute_subsidi_moda')
                ->nullable()
                ->after('id_rute_subsidi');

            $table->foreign(
                'id_rute_subsidi_moda',
                'fk_vp_rute_moda'
            )
                ->references('id_rute_subsidi_moda')
                ->on('rute_subsidi_moda')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });

        /*
        |--------------------------------------------------------------------------
        | 8. Permintaan revisi berdasarkan tujuan
        |--------------------------------------------------------------------------
        */

        Schema::table('permintaan_revisi', function (Blueprint $table) {
            $table->unsignedBigInteger('id_rute_subsidi_tujuan')
                ->nullable()
                ->after('id_rute_asal');

            $table->unsignedBigInteger('id_rute_subsidi_moda')
                ->nullable()
                ->after('id_rute_baru');

            $table->foreign(
                'id_rute_subsidi_tujuan',
                'fk_pr_rute_tujuan'
            )
                ->references('id_rute_subsidi_tujuan')
                ->on('rute_subsidi_tujuan')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign(
                'id_rute_subsidi_moda',
                'fk_pr_rute_moda'
            )
                ->references('id_rute_subsidi_moda')
                ->on('rute_subsidi_moda')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });

        /*
        |--------------------------------------------------------------------------
        | 9. Backfill data lama
        |--------------------------------------------------------------------------
        |
        | Tidak membuat laporan baru.
        | Tidak menghapus laporan lama.
        | Tidak menggabungkan laporan lama.
        | Tidak mengubah status laporan lama.
        |
        */

        DB::transaction(function () {
            $this->backfillModa();
            $this->backfillTujuanModa();
            $this->backfillPengajuanSurat();
            $this->backfillRekomendasiTeknis();
            $this->backfillVerifikasi();
            $this->backfillPermintaanRevisi();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Backfill moda laporan
    |--------------------------------------------------------------------------
    */

    private function backfillModa(): void
    {
        DB::table('rute_subsidi')
            ->orderBy('id_rute_subsidi')
            ->chunkById(200, function ($laporan) {
                foreach ($laporan as $rute) {
                    DB::table('rute_subsidi_moda')->insert([
                        'id_rute_subsidi' => $rute->id_rute_subsidi,
                        'id_moda' => $rute->id_moda,
                        'status_pengajuan' => $rute->status_pengajuan,
                        'created_at' => $rute->created_at,
                        'updated_at' => $rute->updated_at,
                    ]);
                }
            }, 'id_rute_subsidi');
    }

    /*
    |--------------------------------------------------------------------------
    | Backfill moda setiap tujuan
    |--------------------------------------------------------------------------
    */

    private function backfillTujuanModa(): void
    {
        DB::table('rute_subsidi_tujuan')
            ->orderBy('id_rute_subsidi_tujuan')
            ->chunkById(200, function ($tujuan) {
                foreach ($tujuan as $item) {
                    $idRuteModa = DB::table('rute_subsidi_moda')
                        ->where(
                            'id_rute_subsidi',
                            $item->id_rute_subsidi
                        )
                        ->value('id_rute_subsidi_moda');

                    if (!$idRuteModa) {
                        throw new \RuntimeException(
                            'Relasi moda tidak ditemukan untuk tujuan '
                            . $item->id_rute_subsidi_tujuan
                        );
                    }

                    DB::table('rute_subsidi_tujuan_moda')->insert([
                        'id_rute_subsidi' =>
                            $item->id_rute_subsidi,

                        'id_rute_subsidi_tujuan' =>
                            $item->id_rute_subsidi_tujuan,

                        'id_rute_subsidi_moda' =>
                            $idRuteModa,

                        'created_at' => $item->created_at,
                        'updated_at' => $item->updated_at,
                    ]);
                }
            }, 'id_rute_subsidi_tujuan');
    }

    /*
    |--------------------------------------------------------------------------
    | Backfill CHR
    |--------------------------------------------------------------------------
    */

    private function backfillPengajuanSurat(): void
    {
        DB::table('pengajuan_surat')
            ->orderBy('id_pengajuan_surat')
            ->chunkById(200, function ($surat) {
                foreach ($surat as $item) {
                    if (!$item->id_rute_subsidi || !$item->id_moda) {
                        continue;
                    }

                    $idRuteModa = DB::table('rute_subsidi_moda')
                        ->where(
                            'id_rute_subsidi',
                            $item->id_rute_subsidi
                        )
                        ->where('id_moda', $item->id_moda)
                        ->value('id_rute_subsidi_moda');

                    if ($idRuteModa) {
                        DB::table('pengajuan_surat')
                            ->where(
                                'id_pengajuan_surat',
                                $item->id_pengajuan_surat
                            )
                            ->update([
                                'id_rute_subsidi_moda' => $idRuteModa,
                            ]);
                    }
                }
            }, 'id_pengajuan_surat');
    }

    /*
    |--------------------------------------------------------------------------
    | Backfill SRT
    |--------------------------------------------------------------------------
    */

    private function backfillRekomendasiTeknis(): void
    {
        DB::table('rekomendasi_teknis')
            ->orderBy('id_rekomendasi_teknis')
            ->chunkById(200, function ($rekomendasi) {
                foreach ($rekomendasi as $item) {
                    $idRute = DB::table('pengajuan_surat')
                        ->where(
                            'id_pengajuan_surat',
                            $item->id_pengajuan_surat
                        )
                        ->value('id_rute_subsidi');

                    if ($idRute) {
                        DB::table('rekomendasi_teknis')
                            ->where(
                                'id_rekomendasi_teknis',
                                $item->id_rekomendasi_teknis
                            )
                            ->update([
                                'id_rute_subsidi' => $idRute,
                            ]);
                    }
                }
            }, 'id_rekomendasi_teknis');

        /*
         * Tandai SRT aktif hanya jika laporan mempunyai
         * satu SRT dan sudah berstatus Verifikasi Final.
         *
         * Jika terdapat beberapa SRT dalam satu laporan,
         * seluruh dokumen tetap disimpan untuk pemeriksaan.
         */

        $kelompok = DB::table('rekomendasi_teknis')
            ->whereNotNull('id_rute_subsidi')
            ->select(
                'id_rute_subsidi',
                DB::raw(
                    'MAX(id_rekomendasi_teknis) as id_rekomendasi'
                )
            )
            ->groupBy('id_rute_subsidi')
            ->havingRaw('COUNT(*) = 1')
            ->get();

        foreach ($kelompok as $item) {
            $status = DB::table('rute_subsidi')
                ->where(
                    'id_rute_subsidi',
                    $item->id_rute_subsidi
                )
                ->value('status_pengajuan');

            if ($status === 'Verifikasi Final') {
                DB::table('rekomendasi_teknis')
                    ->where(
                        'id_rekomendasi_teknis',
                        $item->id_rekomendasi
                    )
                    ->update([
                        'is_aktif' => true,
                    ]);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Backfill riwayat verifikasi
    |--------------------------------------------------------------------------
    */

    private function backfillVerifikasi(): void
    {
        DB::table('verifikasi_pengajuan')
            ->orderBy('id_verifikasi_pengajuan')
            ->chunkById(200, function ($verifikasi) {
                foreach ($verifikasi as $item) {
                    /*
                     * Verifikasi Final merupakan status
                     * laporan induk, bukan status per moda.
                     */

                    if (
                        $item->status_verifikasi === 'Verifikasi Final'
                    ) {
                        continue;
                    }

                    $idRuteModa = DB::table('rute_subsidi_moda')
                        ->where(
                            'id_rute_subsidi',
                            $item->id_rute_subsidi
                        )
                        ->value('id_rute_subsidi_moda');

                    if ($idRuteModa) {
                        DB::table('verifikasi_pengajuan')
                            ->where(
                                'id_verifikasi_pengajuan',
                                $item->id_verifikasi_pengajuan
                            )
                            ->update([
                                'id_rute_subsidi_moda' => $idRuteModa,
                            ]);
                    }
                }
            }, 'id_verifikasi_pengajuan');
    }

    /*
    |--------------------------------------------------------------------------
    | Backfill permintaan revisi
    |--------------------------------------------------------------------------
    */

    private function backfillPermintaanRevisi(): void
    {
        DB::table('permintaan_revisi')
            ->orderBy('id_permintaan_revisi')
            ->chunkById(200, function ($revisi) {
                foreach ($revisi as $item) {
                    if (!$item->id_rute_baru) {
                        continue;
                    }

                    $idRuteModa = DB::table('rute_subsidi_moda')
                        ->where(
                            'id_rute_subsidi',
                            $item->id_rute_baru
                        )
                        ->where('id_moda', $item->id_moda)
                        ->value('id_rute_subsidi_moda');

                    if ($idRuteModa) {
                        DB::table('permintaan_revisi')
                            ->where(
                                'id_permintaan_revisi',
                                $item->id_permintaan_revisi
                            )
                            ->update([
                                'id_rute_subsidi_moda' => $idRuteModa,
                            ]);
                    }
                }
            }, 'id_permintaan_revisi');
    }

    /*
    |--------------------------------------------------------------------------
    | Rollback
    |--------------------------------------------------------------------------
    */

    public function down(): void
    {
        /*
         * Rollback otomatis sengaja dibatasi.
         * Setelah fitur multimoda digunakan, penghapusan
         * tabel baru dapat menghilangkan data pengajuan.
         */

        throw new \RuntimeException(
            'Rollback otomatis migration multimoda dinonaktifkan. '
            . 'Gunakan prosedur pemulihan database dari backup '
            . 'setelah memastikan tidak ada data baru yang hilang.'
        );
    }
};
