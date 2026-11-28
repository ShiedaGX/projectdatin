<?php

namespace App\Support;

use App\Models\PengajuanSurat;
use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiModa;

class ApprovalMultimoda
{
    /*
    |--------------------------------------------------------------------------
    | VALIDASI RELASI CHR DENGAN LAPORAN DAN MODA
    |--------------------------------------------------------------------------
    */

    public static function relasiModa(
        PengajuanSurat $chr,
        RuteSubsidi $rute
    ): ?RuteSubsidiModa {
        if (
            $chr->id_rute_subsidi === null
            || $chr->id_rute_subsidi_moda === null
            || $chr->id_moda === null
        ) {
            return null;
        }

        if (
            (int) $chr->id_rute_subsidi
                !== (int) $rute->id_rute_subsidi
        ) {
            return null;
        }

        return $rute->ruteModa()
            ->where(
                'id_rute_subsidi_moda',
                $chr->id_rute_subsidi_moda
            )
            ->where(
                'id_moda',
                $chr->id_moda
            )
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN SIKLUS REVIEW
    |--------------------------------------------------------------------------
    */

    public static function siklusAktif(
        PengajuanSurat $chr,
        RuteSubsidiModa $relasi
    ): bool {
        return $chr->id_rute_subsidi !== null
            && $chr->id_rute_subsidi_moda !== null
            && $chr->id_moda !== null
            && (int) $chr->id_rute_subsidi
                === (int) $relasi->id_rute_subsidi
            && (int) $chr->id_rute_subsidi_moda
                === (int) $relasi->id_rute_subsidi_moda
            && (int) $chr->id_moda
                === (int) $relasi->id_moda
            && (int) $chr->siklus_review > 0
            && (int) $chr->siklus_review
                === (int) $relasi->siklus_review;
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN CHR TERBARU
    |--------------------------------------------------------------------------
    */

    public static function chrTerbaru(
        PengajuanSurat $chr,
        RuteSubsidiModa $relasi
    ): bool {
        if (!self::siklusAktif($chr, $relasi)) {
            return false;
        }

        $terbaru = $relasi
            ->pengajuanSuratSiklusAktif()
            ->orderByDesc('id_pengajuan_surat')
            ->first();

        return $terbaru !== null
            && (int) $terbaru->id_pengajuan_surat
                === (int) $chr->id_pengajuan_surat;
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN KELAYAKAN MULAI REVIEW
    |--------------------------------------------------------------------------
    |
    | Hanya CHR terbaru pada siklus aktif yang dapat
    | mulai ditinjau.
    |
    */

    public static function bisaMulai(
        PengajuanSurat $chr,
        RuteSubsidiModa $relasi
    ): bool {
        return self::chrTerbaru($chr, $relasi)
            && $relasi->status_pengajuan
                === StatusPengajuan::V1
            && $chr->status
                === SuratOptions::TERKIRIM;
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN KELAYAKAN KEPUTUSAN
    |--------------------------------------------------------------------------
    */

    public static function bisaPutuskan(
        PengajuanSurat $chr,
        RuteSubsidiModa $relasi
    ): bool {
        return self::chrTerbaru($chr, $relasi)
            && $relasi->status_pengajuan
                === StatusPengajuan::V1
            && $chr->status
                === SuratOptions::DALAM_REVIEW;
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL LAPORAN SESUAI MODA CHR
    |--------------------------------------------------------------------------
    |
    | Laporan asli tidak diubah.
    | Penyaringan dilakukan pada salinan model.
    |
    | Dokumen Pemda tetap menggunakan dokumen laporan
    | induk karena dokumen tersebut digunakan bersama.
    |
    */

    public static function detail(
        RuteSubsidi $rute,
        PengajuanSurat $chr
    ): array {
        $relasi = self::relasiModa(
            $chr,
            $rute
        );

        abort_unless(
            $relasi !== null,
            404,
            'Relasi moda Surat CHR tidak ditemukan.'
        );

        $data = Permohonan::detail($rute);

        $relasi->load([
            'moda',
            'tujuanModa.tujuan.kabKota',
        ]);

        $idRelasi = (int) $relasi
            ->id_rute_subsidi_moda;

        /*
        |--------------------------------------------------------------------------
        | TUJUAN YANG MENJADI CAKUPAN MODA
        |--------------------------------------------------------------------------
        */

        $detailTujuan = $rute->detailTujuan
            ->filter(function ($tujuan) use ($idRelasi) {
                return $tujuan->tujuanModa->contains(
                    fn ($item) =>
                        (int) $item->id_rute_subsidi_moda
                            === $idRelasi
                );
            })
            ->map(function ($tujuan) use ($idRelasi) {
                $salinan = clone $tujuan;

                $salinan->setRelation(
                    'tujuanModa',
                    $tujuan->tujuanModa
                        ->filter(
                            fn ($item) =>
                                (int) $item
                                    ->id_rute_subsidi_moda
                                    === $idRelasi
                        )
                        ->values()
                );

                return $salinan;
            })
            ->values();

        $idTujuan = $detailTujuan
            ->pluck('id_rute_subsidi_tujuan')
            ->map(fn ($id) => (int) $id)
            ->all();

        $idKabKota = $detailTujuan
            ->pluck('id_kab_kota_tujuan')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        /*
        |--------------------------------------------------------------------------
        | TUJUAN UNTUK KOMPONEN BLADE LAMA
        |--------------------------------------------------------------------------
        */

        $tujuan = $rute->tujuan
            ->filter(
                fn ($item) =>
                    in_array(
                        (int) (
                            $item->pivot
                                ->id_rute_subsidi_tujuan ?? 0
                        ),
                        $idTujuan,
                        true
                    )
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | KOMODITAS SESUAI TUJUAN
        |--------------------------------------------------------------------------
        */

        $komoditas = $rute
            ->detailKomoditasTujuan
            ->filter(
                fn ($item) =>
                    in_array(
                        (int) $item->id_kab_kota_tujuan,
                        $idKabKota,
                        true
                    )
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT VERIFIKASI MODA
        |--------------------------------------------------------------------------
        */

        $riwayat = $rute->verifikasi
            ->filter(
                fn ($item) =>
                    $item->id_rute_subsidi_moda !== null
                    && (int) $item
                        ->id_rute_subsidi_moda
                        === $idRelasi
            )
            ->sortBy('id_verifikasi_pengajuan')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | PROYEKSI LAPORAN UNTUK TAMPILAN
        |--------------------------------------------------------------------------
        */

        $tampilan = clone $rute;

        $tampilan->setAttribute(
            'id_moda',
            $relasi->id_moda
        );

        $tampilan->setAttribute(
            'status_pengajuan',
            $relasi->status_pengajuan
        );

        $tampilan->setAttribute(
            'kebutuhan_konektivitas',
            $tujuan
                ->pluck('nama_kab_kota')
                ->filter()
                ->unique()
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->implode(', ')
        );

        $tampilan->setRelation(
            'moda',
            $relasi->moda
        );

        $tampilan->setRelation(
            'daftarModa',
            $rute->daftarModa
                ->filter(
                    fn ($item) =>
                        (int) $item->id_moda
                            === (int) $relasi->id_moda
                )
                ->values()
        );

        $tampilan->setRelation(
            'ruteModa',
            $rute->ruteModa
                ->filter(
                    fn ($item) =>
                        (int) $item
                            ->id_rute_subsidi_moda
                            === $idRelasi
                )
                ->values()
        );

        $tampilan->setRelation(
            'detailTujuan',
            $detailTujuan
        );

        $tampilan->setRelation(
            'tujuan',
            $tujuan
        );

        $tampilan->setRelation(
            'tujuanModa',
            $rute->tujuanModa
                ->filter(
                    fn ($item) =>
                        (int) $item
                            ->id_rute_subsidi_moda
                            === $idRelasi
                )
                ->values()
        );

        $tampilan->setRelation(
            'detailKomoditasTujuan',
            $komoditas
        );

        $tampilan->setRelation(
            'verifikasi',
            $riwayat
        );

        $tampilan->setRelation(
            'pengajuanSurat',
            $rute->pengajuanSurat
                ->filter(
                    fn ($item) =>
                        (int) $item
                            ->id_rute_subsidi_moda
                            === $idRelasi
                )
                ->values()
        );

        /*
        |--------------------------------------------------------------------------
        | DATA UNTUK VIEW APPROVAL
        |--------------------------------------------------------------------------
        */

        $data['rute'] = $tampilan;

        $data['ruteInduk'] = $rute;

        $data['relasiModa'] = $relasi;

        $data['statusInduk'] =
            $rute->status_pengajuan;

        $data['statusModa'] =
            $relasi->status_pengajuan;

        $data['jumlahModaInduk'] =
            $rute->jumlah_moda;

        $data['jumlahTujuanModa'] =
            $detailTujuan->count();

        $data['siklusReview'] =
            (int) $chr->siklus_review;

        $data['siklusAktif'] =
            self::siklusAktif(
                $chr,
                $relasi
            );

        $data['chrTerbaru'] =
            self::chrTerbaru(
                $chr,
                $relasi
            );

        $data['riwayat'] = $riwayat;

        $data['terakhir'] = $riwayat->last();

        return $data;
    }
}
