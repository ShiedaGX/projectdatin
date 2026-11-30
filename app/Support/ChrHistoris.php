<?php

namespace App\Support;

use App\Models\PengajuanSurat;
use App\Models\User;
use App\Services\PengajuanSuratSnapshotService;
use Throwable;

final class ChrHistoris
{
    /*
    |--------------------------------------------------------------------------
    | KONDISI SUMBER DATA CHR
    |--------------------------------------------------------------------------
    */

    public const DRAF = 'draf';

    public const VALID = 'valid';

    public const LEGACY = 'legacy';

    public const INVALID = 'invalid';

    public const DITOLAK = 'akses_ditolak';

    /*
    |--------------------------------------------------------------------------
    | PEMBACAAN SNAPSHOT
    |--------------------------------------------------------------------------
    |
    | Helper ini hanya digunakan untuk kebutuhan tampilan.
    |
    | Tidak mengubah status CHR.
    | Tidak mengubah laporan Pemda.
    | Tidak membuat snapshot pengganti.
    | Tidak digunakan sebagai pengganti otorisasi controller.
    |
    */

    public static function baca(
        PengajuanSurat $chr,
        User $user
    ): array {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI HAK AKSES
        |--------------------------------------------------------------------------
        */

        if (
            !$chr->exists
            || !$chr->bisaDiaksesOleh($user)
        ) {
            return self::hasil(
                self::DITOLAK,
                'Akses tidak tersedia',
                'Anda tidak memiliki hak akses '
                . 'terhadap Surat CHR ini.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BACA RELASI SNAPSHOT
        |--------------------------------------------------------------------------
        */

        try {
            $chr->loadMissing('snapshot');

            $snapshot = $chr->snapshot;

            /*
            |--------------------------------------------------------------------------
            | CHR DRAF
            |--------------------------------------------------------------------------
            */

            if ($chr->status === SuratOptions::DRAF) {
                if ($snapshot !== null) {
                    return self::tidakValid();
                }

                return self::hasil(
                    self::DRAF,
                    'Data Pengajuan Terkini',
                    'Surat masih berstatus draf. '
                    . 'Data mengikuti kondisi laporan terkini.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CHR LAMA TANPA SNAPSHOT
            |--------------------------------------------------------------------------
            */

            if ($snapshot === null) {
                return self::hasil(
                    self::LEGACY,
                    'Arsip Data Pengajuan Belum Tersedia',
                    'Data pengajuan pada saat '
                    . 'CHR dikirim belum tersedia dalam arsip. '
                    . 'Data pengajuan saat ini mungkin berbeda '
                    . 'dari kondisi saat surat dikirim.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VERIFIKASI INTEGRITAS SNAPSHOT
            |--------------------------------------------------------------------------
            */

            $service = app(
                PengajuanSuratSnapshotService::class
            );

            if (!$service->verifikasi($snapshot)) {
                return self::tidakValid();
            }

            $payload = $snapshot->data_snapshot;

            /*
            |--------------------------------------------------------------------------
            | VALIDASI IDENTITAS SNAPSHOT TERHADAP CHR
            |--------------------------------------------------------------------------
            |
            | Status review saat ini tidak dibandingkan
            | dengan status saat pengiriman.
            |
            | Status CHR dapat berubah secara sah
            | setelah proses review INTRAM.
            |
            */

            if (
                $chr->id_rute_subsidi === null
                || $chr->id_rute_subsidi_moda === null
                || $chr->id_moda === null

                || (int) $snapshot->id_pengajuan_surat
                    !== (int) $chr->id_pengajuan_surat

                || (int) $snapshot->siklus_review
                    !== (int) $chr->siklus_review

                || data_get(
                    $payload,
                    'chr.id_pengajuan_surat'
                ) !== (int) $chr->id_pengajuan_surat

                || data_get(
                    $payload,
                    'chr.id_rute_subsidi'
                ) !== (int) $chr->id_rute_subsidi

                || data_get(
                    $payload,
                    'chr.id_rute_subsidi_moda'
                ) !== (int) $chr->id_rute_subsidi_moda

                || data_get(
                    $payload,
                    'chr.id_moda'
                ) !== (int) $chr->id_moda

                || data_get(
                    $payload,
                    'chr.siklus_review'
                ) !== (int) $chr->siklus_review

                || data_get(
                    $payload,
                    'laporan.id_rute_subsidi'
                ) !== (int) $chr->id_rute_subsidi

                || data_get(
                    $payload,
                    'moda.id_rute_subsidi_moda'
                ) !== (int) $chr->id_rute_subsidi_moda

                || data_get(
                    $payload,
                    'moda.id_moda'
                ) !== (int) $chr->id_moda
            ) {
                return self::tidakValid();
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI STRUKTUR PAYLOAD
            |--------------------------------------------------------------------------
            */

            foreach ([
                'meta',
                'chr',
                'laporan',
                'pemda',
                'wilayah_asal',
                'moda',
                'tujuan',
                'dokumen_pemda',
                'dokumen_chr',
                'pengirim',
            ] as $bagian) {
                if (
                    !isset($payload[$bagian])
                    || !is_array($payload[$bagian])
                ) {
                    return self::tidakValid();
                }
            }

            foreach ([
                'tujuan',
                'dokumen_pemda',
                'dokumen_chr',
            ] as $bagian) {
                if (!array_is_list($payload[$bagian])) {
                    return self::tidakValid();
                }

                foreach ($payload[$bagian] as $item) {
                    if (!is_array($item)) {
                        return self::tidakValid();
                    }
                }
            }

            foreach ($payload['tujuan'] as $tujuan) {
                if (
                    !is_array($tujuan['wilayah'] ?? null)
                    || !is_array($tujuan['komoditas'] ?? null)
                    || !array_is_list($tujuan['komoditas'])
                ) {
                    return self::tidakValid();
                }

                foreach ($tujuan['komoditas'] as $komoditas) {
                    if (!is_array($komoditas)) {
                        return self::tidakValid();
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SIAPKAN DATA AMAN UNTUK TAMPILAN
            |--------------------------------------------------------------------------
            |
            | Path penyimpanan internal tidak diteruskan
            | ke Blade.
            |
            | Snapshot asli tidak diubah.
            |
            */

            $dataTampilan = self::bersihkanPayload(
                $payload
            );
            /*
             * FALLBACK NAMA INSTANSI PEMDA
             * Menggunakan data Pemda dalam snapshot.
             * Tidak mengubah payload asli atau hash snapshot.
             */
            $namaInstansi = trim((string) data_get(
                $dataTampilan,
                'pemda.nama_pemda',
                ''
            ));

            if ($namaInstansi === '') {
                $namaInstansi = trim((string) data_get(
                    $dataTampilan,
                    'wilayah_asal.nama_lengkap',
                    ''
                ));
            }

            if ($namaInstansi !== '') {
                $dataTampilan['pengirim']['instansi'] =
                    $namaInstansi;
            }

            return self::hasil(
                self::VALID,
                'Arsip Data Pengajuan Terverifikasi',
                'Arsip ini memuat kondisi data '
                . 'pengajuan pada saat Surat CHR dikirim.',
                $dataTampilan,
                (int) $snapshot->versi_snapshot,
                $snapshot->diambil_at?->toIso8601String()
            );

        } catch (Throwable $e) {
            /*
             * Jangan tampilkan payload mentah
             * apabila snapshot gagal dibaca.
             */

            return self::tidakValid();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SNAPSHOT TIDAK VALID
    |--------------------------------------------------------------------------
    */

    private static function tidakValid(): array
    {
        return self::hasil(
            self::INVALID,
            'Arsip Data Pengajuan Tidak Dapat Diverifikasi',
            'Keabsahan arsip data pengajuan tidak dapat dipastikan. '
            . 'Arsip data pengajuan tidak dapat ditampilkan. '
            . 'Silakan hubungi administrator.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS METADATA INTERNAL DARI DATA TAMPILAN
    |--------------------------------------------------------------------------
    */

    private static function bersihkanPayload(
        array $data
    ): array {
        $hasil = [];

        foreach ($data as $kunci => $nilai) {
            if (in_array($kunci, [
                'path_file',
                'password',
                'password_hash',
                'remember_token',
                'token',
                'username',
            ], true)) {
                continue;
            }

            $hasil[$kunci] = is_array($nilai)
                ? self::bersihkanPayload($nilai)
                : $nilai;
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT HASIL PEMBACAAN
    |--------------------------------------------------------------------------
    */

    private static function hasil(
        string $status,
        string $judul,
        string $pesan,
        ?array $data = null,
        ?int $versi = null,
        ?string $diambilAt = null
    ): array {
        return [
            'status' => $status,

            'judul' => $judul,

            'pesan' => $pesan,

            'valid' => $status === self::VALID,

            'legacy' => $status === self::LEGACY,

            'draf' => $status === self::DRAF,

            'invalid' => $status === self::INVALID,

            'akses_ditolak' =>
                $status === self::DITOLAK,

            'gunakan_data_terkini' =>
                in_array($status, [
                    self::DRAF,
                    self::LEGACY,
                ], true),

            'versi_snapshot' => $versi,

            'diambil_at' => $diambilAt,

            'data' => $data,
        ];
    }
}
