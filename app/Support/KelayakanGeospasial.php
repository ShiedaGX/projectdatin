<?php

namespace App\Support;

use App\Models\PengajuanSurat;
use App\Models\PermintaanRevisi;
use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiModa;
use App\Models\User;

final class KelayakanGeospasial
{
    /*
    |--------------------------------------------------------------------------
    | IAS GSR.03 GEOSPATIAL ELIGIBILITY
    |--------------------------------------------------------------------------
    |
    | Kategori analisis peta.
    | Tidak mengubah status pengajuan pada database.
    |
    */

    public const FINAL = 'FINAL';

    public const SIAP_REVIEW = 'SIAP_REVIEW';

    public const MENUNGGU_SRT = 'MENUNGGU_SRT';

    /*
    |--------------------------------------------------------------------------
    | HAK AKSES PENGAJUAN SEBELUM FINAL
    |--------------------------------------------------------------------------
    */

    public static function bolehPraFinal(User $pengguna): bool
    {
        return $pengguna->isIntram()
            && $pengguna->bisa('chr.tinjau');
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI STATUS CHR PER MODA
    |--------------------------------------------------------------------------
    |
    | V1:
    | - CHR telah dikirim; atau
    | - CHR sedang ditinjau Intram.
    |
    | V2:
    | - CHR sudah disetujui Intram.
    |
    | FINAL:
    | - CHR sudah disetujui.
    |
    | CHR harus sesuai siklus aktif.
    |
    */

    public static function chrMemenuhi(
        RuteSubsidiModa $relasi,
        ?PengajuanSurat $chr
    ): bool {
        if (
            $chr === null
            || !ApprovalMultimoda::siklusAktif(
                $chr,
                $relasi
            )
        ) {
            return false;
        }

        return match ($relasi->status_pengajuan) {

            StatusPengajuan::V1 => in_array(
                $chr->status,
                [
                    SuratOptions::TERKIRIM,
                    SuratOptions::DALAM_REVIEW,
                ],
                true
            ),

            StatusPengajuan::V2,
            StatusPengajuan::FINAL =>
                $chr->status === SuratOptions::DISETUJUI,

            default => false,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | KLASIFIKASI LAPORAN UNTUK PETA
    |--------------------------------------------------------------------------
    */

    public static function kategori(
        RuteSubsidi $rute,
        User $pengguna
    ): ?string {

        // Pertahankan seluruh data final yang sebelumnya
        // sudah dapat diakses melalui query konektivitas.

        if (
            $rute->status_pengajuan
                === StatusPengajuan::FINAL
        ) {
            return self::FINAL;
        }

        if (!self::bolehPraFinal($pengguna)) {
            return null;
        }

        if (
            !in_array(
                $rute->status_pengajuan,
                [
                    StatusPengajuan::V1,
                    StatusPengajuan::V2,
                ],
                true
            )
        ) {
            return null;
        }

        $rute->loadMissing([
            'ruteModa.pengajuanSurat.snapshot',
            'permintaanRevisi',
        ]);

        if ($rute->ruteModa->isEmpty()) {
            return null;
        }

        if (
            $rute->permintaanRevisi->contains(
                'status',
                PermintaanRevisi::MENUNGGU
            )
        ) {
            return null;
        }

        $semuaDisetujui = true;

        $modaDiperiksa = [];

        foreach ($rute->ruteModa as $relasi) {

            if (
                (int) $relasi->id_rute_subsidi
                    !== (int) $rute->id_rute_subsidi
                || (int) $relasi->id_moda <= 0
                || (int) $relasi->siklus_review <= 0
            ) {
                return null;
            }

            $idModa = (int) $relasi->id_moda;

            if (isset($modaDiperiksa[$idModa])) {
                return null;
            }

            $modaDiperiksa[$idModa] = true;

            /*
             * Accessor chr_terbaru memilih CHR dengan ID
             * terbaru pada siklus review yang aktif.
             *
             * Relasi pengajuanSurat telah dimuat.
             */

            $chr = $relasi->chr_terbaru;

            if (!self::chrMemenuhi($relasi, $chr)) {
                return null;
            }

            /*
             * Periksa integritas arsip CHR.
             *
             * CHR legacy tanpa snapshot dipertahankan
             * sesuai mekanisme kompatibilitas IAS.
             *
             * Snapshot tidak valid atau akses ditolak
             * tidak boleh digunakan untuk pra-final.
             */

            $historis = ChrHistoris::baca(
                $chr,
                $pengguna
            );

            if (
                !in_array(
                    $historis['status'] ?? null,
                    [
                        ChrHistoris::VALID,
                        ChrHistoris::LEGACY,
                    ],
                    true
                )
            ) {
                return null;
            }

            if (
                $chr->status
                    !== SuratOptions::DISETUJUI
            ) {
                $semuaDisetujui = false;
            }
        }

        /*
         * V2 pada laporan induk hanya konsisten ketika
         * seluruh CHR terkait telah disetujui.
         */

        if (
            $rute->status_pengajuan === StatusPengajuan::V2
            && !$semuaDisetujui
        ) {
            return null;
        }

        return $semuaDisetujui

            ? self::MENUNGGU_SRT

            : self::SIAP_REVIEW;
    }

    public static function label(string $kategori): string
    {
        return match ($kategori) {

            self::FINAL =>
                'Verifikasi Final',

            self::SIAP_REVIEW =>
                'Siap/Sedang Ditinjau Intram',

            self::MENUNGGU_SRT =>
                'Menunggu Rekomendasi Teknis',

            default =>
                'Tidak tersedia',
        };
    }
}