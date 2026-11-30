<?php

namespace App\Support;

use App\Models\RuteSubsidiTujuanModa;
use App\Models\User;
use Generator;
use Illuminate\Support\Facades\DB;

final class KonektivitasRegional
{
    /*
    |--------------------------------------------------------------------------
    | SUMBER DATA KONEKTIVITAS REGIONAL
    |--------------------------------------------------------------------------
    |
    | Satu hubungan merupakan kombinasi:
    | - Satu laporan
    | - Satu tujuan
    | - Satu moda
    |
    | Dashboard dan peta menggunakan sumber data yang sama.
    |
    | Komoditas tetap merupakan data pada tingkat tujuan,
    | bukan komoditas terpisah untuk setiap moda.
    |
    */

    /*
     * IAS GSR.03
     *
     * Dashboard, Peta Konektivitas, dan ekspor
     * konektivitas tetap menggunakan hubungan().
     */

    public static function hubungan(User $pengguna): Generator
    {
        yield from self::bacaHubungan(
            $pengguna,
            false
        );
    }

    /*
     * Entry point khusus Peta Geospasial.
     * Role dan izin tetap diperiksa pada server.
     */

    public static function hubunganGeospasial(
        User $pengguna
    ): Generator {
        yield from self::bacaHubungan(
            $pengguna,
            KelayakanGeospasial::bolehPraFinal(
                $pengguna
            )
        );
    }

    public static function hubunganMonitoring(User $pengguna): Generator
    {
        abort_unless(
            $pengguna->isIntram() || $pengguna->isModa(),
            403
        );

        yield from self::bacaHubungan(
            $pengguna,
            false,
            true
        );
    }

    private static function bacaHubungan(
        User $pengguna,
        bool $praFinal,
        bool $monitoring = false
    ): Generator
    {
        /*
        |--------------------------------------------------------------------------
        | PEMBATASAN AKSES SERVER
        |--------------------------------------------------------------------------
        */

        $query = RuteSubsidiTujuanModa::query()
            ->whereHas('rute', function ($rute) use ($pengguna, $praFinal, $monitoring) {
                $rute->whereIn(
                    'status_pengajuan',
                    $monitoring
                        ? [
                            StatusPengajuan::MENUNGGU,
                            'Diajukan',
                            'Disetujui',
                            StatusPengajuan::REVISI,
                            StatusPengajuan::V1,
                            StatusPengajuan::V2,
                            StatusPengajuan::FINAL,
                        ]
                        : ($praFinal
                            ? [
                                StatusPengajuan::FINAL,
                                StatusPengajuan::V1,
                                StatusPengajuan::V2,
                            ]
                            : [StatusPengajuan::FINAL])
                );

                if (
                    !$pengguna->isModa()
                    && !$pengguna->isSuperAdmin()
                    && !$pengguna->isIntram()
                ) {
                    $rute->whereHas(
                        'pemda',
                        fn ($pemda) => $pemda->where(
                            'id_user',
                            $pengguna->id_user
                        )
                    );
                }
            });

        if ($pengguna->isModa()) {

            if ($pengguna->id_moda === null) {
                return;
            }

            $query->whereHas(
                'ruteModa',
                fn ($moda) => $moda->where(
                    'id_moda',
                    $pengguna->id_moda
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PEMETAAN SEKTOR KOMODITAS
        |--------------------------------------------------------------------------
        */

        $sektorPerKomoditas = DB::table('master_komoditas as k')
            ->join(
                'master_sektor as s',
                's.id_sektor',
                '=',
                'k.id_sektor'
            )
            ->get([
                'k.nama_komoditas',
                's.nama_sektor',
            ])
            ->groupBy(
                fn ($row) => mb_strtolower(
                    trim((string) $row->nama_komoditas)
                )
            )
            ->map(
                fn ($rows) => $rows
                    ->pluck('nama_sektor')
                    ->unique()
                    ->values()
                    ->all()
            );

        /*
        |--------------------------------------------------------------------------
        | PEMBACAAN RELASI MULTIMODA
        |--------------------------------------------------------------------------
        */

        $query->with([
            'rute.kabKotaAsal.provinsi',
            'rute.detailKomoditasTujuan',
            'tujuan.kabKota.provinsi',
            'ruteModa.moda',
        ]);


        if ($monitoring) {
            $query->with([
                'ruteModa.pengajuanSurat',
                'rute.ruteModa.pengajuanSurat',
                'rute.rekomendasiAktif',
            ]);
        }

        $cacheSrt = [];

        if ($praFinal) {

            $query->with([
                'rute.ruteModa.pengajuanSurat.snapshot',
                'rute.permintaanRevisi',
            ]);

        }

        foreach (
            $query->lazyById(
                150,
                'id_rute_subsidi_tujuan_moda'
            ) as $item
        ) {
            $rute = $item->rute;

            $relasiModa = $item->ruteModa;

            $detailTujuan = $item->tujuan;

            /*
             * Abaikan relasi tidak lengkap atau tidak konsisten.
             */

            if (
                !$rute
                || !$relasiModa
                || !$detailTujuan
            ) {
                continue;
            }

            $idRute = (int) $rute->id_rute_subsidi;

            $kategoriGeospasial =
                KelayakanGeospasial::FINAL;

            if (!$monitoring && $rute->status_pengajuan !== StatusPengajuan::FINAL) {
                if (!$praFinal) {
                    continue;
                }

                $kategoriGeospasial =
                    KelayakanGeospasial::kategori(
                        $rute,
                        $pengguna
                    );

                if ($kategoriGeospasial === null) {
                    continue;
                }
            }

            if (
                (int) $relasiModa->id_rute_subsidi !== $idRute
                || (int) $detailTujuan->id_rute_subsidi !== $idRute
            ) {
                continue;
            }

            $idModa = (int) $relasiModa->id_moda;

            if ($idModa <= 0) {
                continue;
            }

            /*
             * Pemeriksaan ulang cakupan moda.
             */

            if (
                $pengguna->isModa()
                && (int) $pengguna->id_moda !== $idModa
            ) {
                continue;
            }

            $statusMonitoring = null;

            if ($monitoring) {
                $statusMonitoring = self::statusMonitoring(
                    $rute,
                    $relasiModa,
                    $cacheSrt
                );

                if ($statusMonitoring === null) {
                    continue;
                }
            }

            $asal = $rute->kabKotaAsal;

            $tujuan = $detailTujuan->kabKota;

            if (
                !self::punyaKoordinat($asal)
                || !self::punyaKoordinat($tujuan)
            ) {
                continue;
            }

            $namaModa = $relasiModa->moda?->nama_moda
                ?: match ($idModa) {
                    1 => 'Darat',
                    2 => 'Laut',
                    3 => 'Udara',
                    4 => 'Kereta Api',
                    default => 'Moda #' . $idModa,
                };

            $komoditas = self::komoditasTujuan(
                $rute,
                $detailTujuan,
                $sektorPerKomoditas
            );

            $jarak = self::jarakKm(
                $asal,
                $tujuan
            );

            yield [
                'id_hubungan' =>
                    (int) $item->id_rute_subsidi_tujuan_moda,

                'id_rute_subsidi' =>
                    $idRute,

                'id_detail_tujuan' =>
                    (int) $detailTujuan->id_rute_subsidi_tujuan,

                'id_rute_subsidi_moda' =>
                    (int) $relasiModa->id_rute_subsidi_moda,

                'nomor_laporan' =>
                    $rute->nomor_laporan,

                'tanggal_pengajuan' =>
                    $rute->getRawOriginal('tanggal_pengajuan')
                        ? substr(
                            (string) $rute->getRawOriginal(
                                'tanggal_pengajuan'
                            ),
                            0,
                            10
                        )
                        : null,

                'id_moda' =>
                    $idModa,

                'nama_moda' =>
                    $namaModa,

                'asal' =>
                    $asal,

                'tujuan' =>
                    $tujuan,

                'klasifikasi' =>
                    $rute->klasifikasi_label,

                'jarak' =>
                    round($jarak, 1),

                'kelas_jarak' =>
                    self::kelasJarak($jarak),

                'status_pengajuan' =>
                    $rute->status_pengajuan,

                'status_moda' =>
                    $relasiModa->status_pengajuan,

                'status_monitoring' => $statusMonitoring,

                'kategori_geospasial' =>
                    $kategoriGeospasial,

                'label_geospasial' =>
                    KelayakanGeospasial::label(
                        $kategoriGeospasial
                    ),

                'siklus_review' =>
                    (int) $relasiModa->siklus_review,

                'komoditas' =>
                    $komoditas,
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | KOMODITAS PER TUJUAN
    |--------------------------------------------------------------------------
    */

    private static function statusMonitoring(
        $rute,
        $moda,
        array &$cacheSrt
    ): ?string {
        $status = StatusPengajuan::normalisasi(
            $moda->status_pengajuan
        );

        $statusInduk = StatusPengajuan::normalisasi(
            $rute->status_pengajuan
        );

        if ($status === StatusPengajuan::MENUNGGU) {
            return 'baru';
        }

        if (!in_array($status, [
            StatusPengajuan::V1,
            StatusPengajuan::V2,
            StatusPengajuan::FINAL,
            'Disetujui',
        ], true)) {
            return null;
        }

        $chr = $moda->pengajuanSurat
            ->filter(function ($surat) use ($rute, $moda) {
                return (int) $surat->siklus_review
                        === (int) $moda->siklus_review
                    && (int) $surat->id_rute_subsidi
                        === (int) $rute->id_rute_subsidi
                    && (int) $surat->id_moda
                        === (int) $moda->id_moda;
            })
            ->sortByDesc('id_pengajuan_surat')
            ->first();

        /*
         * Pertahankan laporan final yang sudah ada,
         * termasuk kompatibilitas data lama.
         */

        if ($statusInduk === StatusPengajuan::FINAL) {
            return 'final';
        }

        if (!$chr) {
            return 'chr';
        }

        if (in_array($chr->status, [
            SuratOptions::TERKIRIM,
            SuratOptions::DALAM_REVIEW,
        ], true)) {
            return 'review';
        }

        if ($chr->status !== SuratOptions::DISETUJUI) {
            return 'chr';
        }

        /*
         * SRT merupakan dokumen laporan induk.
         * Semua CHR harus disetujui.
         */

        $id = (int) $rute->id_rute_subsidi;

        if (!array_key_exists($id, $cacheSrt)) {

            $semuaChr = $rute->semua_chr_disetujui;

            $revisiTerbuka =
                \App\Models\PermintaanRevisi::query()
                    ->untukLaporan($id)
                    ->terbuka()
                    ->exists();

            $cacheSrt[$id] = [
                'semua_chr' => $semuaChr,
                'revisi' => $revisiTerbuka,
                'srt_aktif' => $rute->srt_aktif !== null,
            ];
        }

        $kondisi = $cacheSrt[$id];

        if (
            !$kondisi['semua_chr']
            || $kondisi['revisi']
            || $statusInduk !== StatusPengajuan::V2
        ) {
            return 'menunggu_chr';
        }

        /*
         * Jangan menyimpulkan final hanya
         * berdasarkan keberadaan SRT aktif.
         */

        if ($kondisi['srt_aktif']) {
            return 'menunggu_chr';
        }

        return 'srt';
    }

    private static function komoditasTujuan(
        $rute,
        $detailTujuan,
        $sektorPerKomoditas
    ): array {
        $rincian = $rute->detailKomoditasTujuan
            ->filter(
                fn ($item) =>
                    (int) $item->id_kab_kota_tujuan
                    === (int) $detailTujuan->id_kab_kota_tujuan
            );

        $hasil = [];

        /*
         * Format komoditas terbaru.
         */

        foreach ($rincian as $item) {

            $nama = trim(
                (string) $item->nama_komoditas
            );

            if ($nama === '') {
                continue;
            }

            $sektor = $sektorPerKomoditas->get(
                mb_strtolower($nama),
                []
            );

            $jumlah = $item->jumlah;

            if ($jumlah === null) {
                $jumlah = $item->berat;
            }

            $hasil[] = [
                'id_entri' =>
                    'baru:' . $item->getKey(),

                'nama' =>
                    $nama,

                'jumlah' =>
                    $jumlah === null
                        ? null
                        : (float) $jumlah,

                'satuan' =>
                    trim((string) $item->satuan_data)
                        ?: null,

                'sektor' =>
                    count($sektor) === 1
                        ? $sektor[0]
                        : null,
            ];
        }

        /*
         * Fallback data lama hanya jika belum terdapat
         * rincian komoditas baru untuk tujuan tersebut.
         */

        if ($rincian->isEmpty()) {

            $nama = trim(
                (string) $detailTujuan->komoditas
            );

            if ($nama !== '') {

                $sektor = $sektorPerKomoditas->get(
                    mb_strtolower($nama),
                    []
                );

                $hasil[] = [
                    'id_entri' =>
                        'lama:' . $detailTujuan->getKey(),

                    'nama' =>
                        $nama,

                    'jumlah' =>
                        $detailTujuan->berat === null
                            ? null
                            : (float) $detailTujuan->berat,

                    'satuan' =>
                        null,

                    'sektor' =>
                        count($sektor) === 1
                            ? $sektor[0]
                            : null,
                ];
            }
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI KOORDINAT
    |--------------------------------------------------------------------------
    */

    public static function punyaKoordinat($kab): bool
    {
        return $kab !== null
            && is_numeric($kab->latitude)
            && is_numeric($kab->longitude)
            && is_finite((float) $kab->latitude)
            && is_finite((float) $kab->longitude)
            && abs((float) $kab->latitude) <= 90
            && abs((float) $kab->longitude) <= 180;
    }

    /*
    |--------------------------------------------------------------------------
    | PERHITUNGAN JARAK GARIS LURUS
    |--------------------------------------------------------------------------
    */

    public static function jarakKm($a, $b): float
    {
        $lat1 = deg2rad(
            (float) $a->latitude
        );

        $lat2 = deg2rad(
            (float) $b->latitude
        );

        $dlat = $lat2 - $lat1;

        $dlon = deg2rad(
            (float) $b->longitude
            - (float) $a->longitude
        );

        $h = sin($dlat / 2) ** 2
            + cos($lat1)
            * cos($lat2)
            * sin($dlon / 2) ** 2;

        return 6371.0088 * 2
            * asin(
                sqrt(
                    max(0.0, min(1.0, $h))
                )
            );
    }

    public static function kelasJarak(float $jarak): string
    {
        return match (true) {
            $jarak < 100 => '<100 km',
            $jarak < 300 => '100–300 km',
            $jarak < 700 => '300–700 km',
            $jarak <= 1500 => '700–1500 km',
            default => '>1500 km',
        };
    }
}
